<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CashierController extends Controller
{
    private const PAY_LOCK = 'Please wait. An M-Pesa payment is still being confirmed.';

    /* ================================================================
     | PERMISSIONS
     * ================================================================ */

    private function requirePermission(string $permission): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isActive(),
            403,
            'Your account is inactive.'
        );

        abort_unless(
            $user->hasStaffPermission($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

    /* ================================================================
     | BRANCH MANAGEMENT
     * ================================================================ */

    private function hasBranchStock(): bool
    {
        return Schema::hasTable('branch_stocks')
            && Schema::hasColumn('branch_stocks', 'branch_id')
            && Schema::hasColumn('branch_stocks', 'product_id')
            && Schema::hasColumn('branch_stocks', 'quantity');
    }

    /**
     * Company Owner and Admin can access all company branches.
     */
    private function canAccessAllBranches(): bool
    {
        $user = auth()->user();

        return $user && (
            $user->isCompanyOwner()
            || $user->hasRole('admin', 'web')
        );
    }

    /**
     * Resolve the operational branch for the logged-in employee.
     *
     * Company Owner and Admin:
     * - Can operate in any active branch.
     * - Follow the branch selected in current_branch_id.
     * - Can access all branches from other modules.
     * - Must select a specific branch before cashier operations.
     *
     * Branch Managers and Cashiers:
     * - Can only operate in their assigned active branches.
     * - Cannot use the All Branches selection.
     *
     * Returns one active branch ID.
     */
   private function currentBranchId(): int
{
    $user = auth()->user();

    abort_unless($user && $user->isActive(), 403, 'Your account is inactive.');

    abort_unless(
        Schema::hasTable('branches'),
        403,
        'Branches are not configured.'
    );

    $branches = DB::table('branches')
        ->where('is_active', 1);

    if (Schema::hasColumn('branches', 'deleted_at')) {
        $branches->whereNull('deleted_at');
    }

    $canAccessAll = $user->isCompanyOwner()
        || $user->hasRole('admin', 'web');

    $selected = session('current_branch_id');

    // Company Owner and Admin use the branch selected in the layout.
    if ($canAccessAll) {
        if ($selected === 'all') {
            abort(403, 'Please select a specific branch before using the cashier.');
        }

        if (is_numeric($selected) && (int) $selected > 0) {
            $branch = (clone $branches)
                ->where('id', (int) $selected)
                ->first();

            if ($branch) {
                return (int) $branch->id;
            }
        }

        // No valid selection: use Main Branch, then the first active branch.
        $branch = (clone $branches)
            ->orderByDesc('is_main')
            ->orderBy('id')
            ->first();

        abort_unless($branch, 403, 'No active branch is available.');

        session(['current_branch_id' => (int) $branch->id]);

        return (int) $branch->id;
    }

    // Other employees can only use branches assigned to them.
    abort_unless(
        Schema::hasTable('branch_user'),
        403,
        'Branch assignments are not configured.'
    );

    $assigned = (clone $branches)
        ->join('branch_user', 'branches.id', '=', 'branch_user.branch_id')
        ->where('branch_user.user_id', $user->id)
        ->select('branches.id', 'branches.is_main')
        ->orderByDesc('branches.is_main')
        ->orderBy('branches.id')
        ->get();

    abort_if(
        $assigned->isEmpty(),
        403,
        'You are not assigned to an active branch.'
    );

    $selectedBranch = $assigned->firstWhere('id', (int) $selected);

    $branchId = (int) ($selectedBranch?->id ?? $assigned->first()->id);

    session(['current_branch_id' => $branchId]);

    return $branchId;
}

    private function branchStockQuery(int $branchId, int $productId)
    {
        return DB::table('branch_stocks')
            ->where('branch_id', $branchId)
            ->where('product_id', $productId);
    }

    /* ================================================================
     | PAGE
     * ================================================================ */

    public function index(Request $request)
    {
        $this->requirePermission('view sales');

        $uid = auth()->id();
        $me = auth()->user();

        $branchId = $this->currentBranchId();

        $receiptId = (int) $request->query('receipt', 0);
        $receiptOrd = $receiptId
            ? $this->ownOrder($receiptId)
            : null;

        if (! $receiptOrd) {
            $receiptId = 0;
        }

        $autoPrint = false;

        if ($receiptOrd && $receiptOrd->status === 'paid') {
            $autoPrint = (bool) session()->pull(
                "autoprint.$receiptId",
                false
            );

            if (! $autoPrint && ! $request->boolean('print')) {
                session()->reflash();

                return redirect()->route('cashier.index');
            }
        }

        $selectedId = (int) $request->query('order', 0) ?: $receiptId;

        $selected = $selectedId
            ? $this->ownOrder($selectedId)
            : null;

        if (
            $selected
            && ! in_array($selected->status, ['open', 'held'], true)
        ) {
            $selected = null;
        }

        if (! $selected) {
            $selectedId = 0;
        }

        $cur = $this->setting('currency', 'KES');
        $taxRate = (float) $this->setting('tax_rate', '0');
        $taxLbl = $this->setting('tax_label', 'VAT');

        $taxPct = rtrim(
            rtrim(number_format($taxRate, 2), '0'),
            '.'
        );

        $money = fn ($v) => $cur . ' ' . number_format((float) $v, 2);

        $items = $selected
            ? $this->items($selectedId)
            : collect();

        $selIsOpen = $selected && $selected->status === 'open';
        $selHeld = $selected && $selected->status === 'held';

        $selDue = $selected
            ? $this->due($selected)
            : 0.0;

        $sum = $selected
            ? $this->summary($selected)
            : [
                'cash' => 0,
                'mpesa' => 0,
                'paid' => 0,
                'remaining' => 0,
            ];

        $selPending = $selIsOpen && $this->hasPending($selectedId);

        $editLocked = $selIsOpen
            && ($selPending || $sum['paid'] > 0);

        $selTax = ($selected && $taxRate > 0)
            ? $selDue * $taxRate / (100 + $taxRate)
            : 0.0;

        $inCart = [];

        if ($selIsOpen) {
            foreach ($items as $it) {
                $inCart[(int) $it->product_id] = (int) $it->qty;
            }
        }

        $lastPay = $selectedId
            ? DB::table('payments')
                ->where('order_id', $selectedId)
                ->orderByDesc('id')
                ->first()
            : null;

        $banner = $this->banner(
            $selIsOpen,
            $selPending,
            $sum,
            $lastPay
        );

        $paper = in_array(
            $request->query('paper'),
            ['58', '80'],
            true
        )
            ? $request->query('paper')
            : (
                $this->setting('receipt_paper', '80') === '58'
                    ? '58'
                    : '80'
            );

        /* ------------------------------------------------------------
         | BRANCH-SPECIFIC PRODUCTS
         * ------------------------------------------------------------ */

        $productQuery = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.active', 1)
            ->orderBy('c.name')
            ->orderBy('p.name');

        if ($this->hasBranchStock()) {
            $productQuery->leftJoin('branch_stocks as bs', function ($join) use ($branchId) {
                $join->on('bs.product_id', '=', 'p.id')
                    ->where('bs.branch_id', '=', $branchId);
            });

            $productQuery->select(
                'p.id',
                'p.name',
                'p.price',
                'p.sku',
                'p.image_path',
                'p.track_stock',
                'p.reorder_level',
                DB::raw('COALESCE(bs.quantity, 0) as stock'),
                DB::raw("COALESCE(c.name, 'General') as category")
            );
        } else {
            $productQuery->select(
                'p.id',
                'p.name',
                'p.price',
                'p.sku',
                'p.image_path',
                'p.track_stock',
                'p.reorder_level',
                DB::raw('0 as stock'),
                DB::raw("COALESCE(c.name, 'General') as category")
            );
        }

        $products = $productQuery->get();

        $categories = $products
            ->pluck('category')
            ->unique()
            ->values();

        /* ------------------------------------------------------------
         | APPROVED CREDIT CUSTOMERS
         * ------------------------------------------------------------ */

        $creditCustomers = DB::table('credit_accounts as ca')
            ->join('customers as c', 'c.id', '=', 'ca.customer_id')
            ->where('ca.status', 'active')
            ->select(
                'ca.id as credit_account_id',
                'c.id',
                'c.name',
                'c.phone',
                'ca.credit_limit'
            )
            ->selectSub(function ($query) {
                $query->from('credit_transactions')
                    ->whereColumn('credit_account_id', 'ca.id')
                    ->selectRaw("
                        COALESCE(
                            SUM(
                                CASE
                                    WHEN type = 'charge' THEN amount
                                    WHEN type = 'adjustment' THEN amount
                                    WHEN type = 'payment' THEN -amount
                                    ELSE 0
                                END
                            ),
                            0
                        )
                    ");
            }, 'balance')
            ->orderBy('c.name')
            ->get()
            ->map(function ($customer) {
                $customer->balance = (float) $customer->balance;
                $customer->credit_limit = (float) $customer->credit_limit;

                $customer->available_credit = max(
                    0,
                    round(
                        $customer->credit_limit - $customer->balance,
                        2
                    )
                );

                return $customer;
            })
            ->filter(fn ($customer) => $customer->available_credit > 0)
            ->values();

        $quick = [round($sum['remaining'], 2)];

        foreach ([500, 1000, 2000, 5000] as $note) {
            if ($note > $sum['remaining']) {
                $quick[] = $note;
            }
        }

        $quick = array_slice(
            array_values(array_unique($quick)),
            0,
            4
        );

        return response()->view('cashier.index', [
            'me' => $me,
            'meInit' => strtoupper(mb_substr($me->name, 0, 1)),

            'branchId' => $branchId,

            'shop' => $this->setting('shop_name', 'POS'),
            'shopAddr' => $this->setting('shop_address', ''),
            'shopTel' => $this->setting('shop_phone', ''),
            'shopPin' => $this->setting('shop_pin', ''),
            'footer' => $this->setting(
                'receipt_footer',
                'Thank you for your business!'
            ),

            'cur' => $cur,
            'taxRate' => $taxRate,
            'taxLabel' => $taxLbl,
            'taxPct' => $taxPct,
            'm' => $money,

            'today' => $this->today($uid, $money),

            'products' => $products,
            'categories' => $categories,
            'creditCustomers' => $creditCustomers,

            'openOrders' => $this->listOrders('open'),
            'heldOrders' => $this->listOrders('held'),
            'recentPaid' => $this->recentPaid($uid),

            'selected' => $selected,
            'selectedId' => $selectedId,
            'items' => $items,

            'selIsOpen' => $selIsOpen,
            'selHeld' => $selHeld,
            'selDue' => $selDue,

            'sum' => $sum,
            'selPending' => $selPending,
            'editLocked' => $editLocked,
            'selTax' => $selTax,
            'inCart' => $inCart,

            'banner' => $banner,
            'quick' => $quick,
            'paper' => $paper,

            'receipt' => $receiptOrd
                ? $this->receipt($receiptOrd, $receiptId, $taxRate, $cur)
                : null,

            'receiptOrd' => $receiptOrd,
            'receiptId' => $receiptId,

            'autoPrint' => $autoPrint || (bool) $request->query('print'),

            'closeUrl' => route('cashier.index'),
        ])->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT',
        ]);
    }

    /* ================================================================
     | ACTIONS
     * ================================================================ */

    public function act(Request $request)
    {
        $uid = auth()->id();
        $user = auth()->user();

        abort_unless(
            $user && $user->isActive(),
            403,
            'Your account is inactive.'
        );

        $branchId = $this->currentBranchId();

        $oid = (int) $request->input('order_id', 0);
        $action = (string) $request->input('action', '');

        $target = route(
            'cashier.index',
            $oid ? ['order' => $oid] : []
        );

        $requiredPermission = match ($action) {
            'new' => 'create sales',
            'add' => $oid ? 'edit sales' : 'create sales',
            'qty', 'rename', 'hold', 'resume' => 'edit sales',
            'discount' => 'apply discounts',
            'cancel' => 'cancel sales',
            'pay' => 'create sales',
            default => null,
        };

        if ($requiredPermission !== null) {
            $this->requirePermission($requiredPermission);
        }

        if (
            $action === 'pay'
            && $request->input('method') === 'credit'
        ) {
            $this->requirePermission('manage credit');
        }

        // Enforce the effective permission, including explicit Deny overrides.
        $requiredPermission = match ($action) {
            'new' => 'create sales',
            'add' => $oid ? 'edit sales' : 'create sales',
            'qty', 'rename', 'hold', 'resume' => 'edit sales',
            'discount' => 'apply discounts',
            'cancel' => 'cancel sales',
            'pay' => 'create sales',
            default => null,
        };

        if ($requiredPermission !== null) {
            $this->requirePermission($requiredPermission);
        }

        if ($action === 'pay' && $request->input('method') === 'credit') {
            $this->requirePermission('manage credit');
        }

        try {
            switch ($action) {

                case 'new':

                    $oid = DB::table('orders')->insertGetId([
                        'user_id' => $uid,
                        'branch_id' => $branchId,
                        'status' => 'open',
                        'table_no' => $this->tableName($request),
                        'total' => 0,
                        'discount' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $this->ensureReceiptNumber($oid);

                    return $this->go(
                        route('cashier.index', ['order' => $oid]),
                        'success',
                        "Order #$oid opened."
                    );

                case 'add':

                    $product = DB::table('products')
                        ->where('id', (int) $request->input('product_id'))
                        ->where('active', 1)
                        ->first();

                    if (! $product) {
                        return $this->go(
                            $target,
                            'error',
                            'That product is not available.'
                        );
                    }

                    $order = $oid
                        ? $this->ownOrder($oid)
                        : null;

                    if ($order && $block = $this->editBlock($order)) {
                        return $this->go($target, 'error', $block);
                    }

                    if (! $order || $order->status !== 'open') {
                        $oid = DB::table('orders')->insertGetId([
                            'user_id' => $uid,
                            'branch_id' => $branchId,
                            'status' => 'open',
                            'total' => 0,
                            'discount' => 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $this->ensureReceiptNumber($oid);
                    } else {
                        $this->ensureReceiptNumber($oid);
                    }

                    $existing = DB::table('order_items')
                        ->where('order_id', $oid)
                        ->where('product_id', $product->id)
                        ->first();

                    if ($existing) {
                        DB::table('order_items')
                            ->where('id', $existing->id)
                            ->update([
                                'qty' => min(99, $existing->qty + 1),
                            ]);
                    } else {
                        DB::table('order_items')->insert([
                            'order_id' => $oid,
                            'product_id' => $product->id,
                            'name' => $product->name,
                            'price' => $product->price,
                            'qty' => 1,
                        ]);
                    }

                    $this->recalc($oid);

                    return redirect(
                        route('cashier.index', ['order' => $oid])
                    );

                case 'qty':

                    $order = $this->ownOrder($oid);

                    if (! $order || $order->status !== 'open') {
                        return $this->go(
                            $target,
                            'error',
                            'This order is closed.'
                        );
                    }

                    if ($block = $this->editBlock($order)) {
                        return $this->go($target, 'error', $block);
                    }

                    $item = (int) $request->input('item_id', 0);
                    $qty = (int) $request->input('qty', 0);

                    if ($qty <= 0) {
                        DB::table('order_items')
                            ->where('id', $item)
                            ->where('order_id', $oid)
                            ->delete();
                    } else {
                        DB::table('order_items')
                            ->where('id', $item)
                            ->where('order_id', $oid)
                            ->update([
                                'qty' => min(99, $qty),
                            ]);
                    }

                    $this->recalc($oid);

                    return redirect($target);

                case 'rename':

                    $order = $this->ownOrder($oid);

                    if (! $order || $order->status !== 'open') {
                        return $this->go(
                            $target,
                            'error',
                            'This order is closed.'
                        );
                    }

                    if ($block = $this->editBlock($order)) {
                        return $this->go($target, 'error', $block);
                    }

                    DB::table('orders')
                        ->where('id', $oid)
                        ->where('branch_id', $branchId)
                        ->update([
                            'table_no' => $this->tableName($request),
                            'updated_at' => now(),
                        ]);

                    return $this->go(
                        $target,
                        'success',
                        'Table or customer updated.'
                    );

                case 'discount':

                    $order = $this->ownOrder($oid);

                    if (! $order || $order->status !== 'open') {
                        return $this->go(
                            $target,
                            'error',
                            'This order is closed.'
                        );
                    }

                    if ($block = $this->editBlock($order)) {
                        return $this->go($target, 'error', $block);
                    }

                    $amt = round(
                        min(
                            max(
                                0.0,
                                (float) $request->input('discount', 0)
                            ),
                            (float) $order->total
                        ),
                        2
                    );

                    DB::table('orders')
                        ->where('id', $oid)
                        ->where('branch_id', $branchId)
                        ->update([
                            'discount' => $amt,
                            'updated_at' => now(),
                        ]);

                    return $this->go(
                        $target,
                        'success',
                        $amt > 0
                            ? 'Discount of ' . $this->money($amt) . ' applied.'
                            : 'Discount removed.'
                    );

                case 'hold':

                    $order = $this->ownOrder($oid);

                    if (! $order || $order->status !== 'open') {
                        return $this->go(
                            $target,
                            'error',
                            'This order cannot be held.'
                        );
                    }

                    if ($block = $this->editBlock($order)) {
                        return $this->go($target, 'error', $block);
                    }

                    DB::table('orders')
                        ->where('id', $oid)
                        ->where('branch_id', $branchId)
                        ->update([
                            'status' => 'held',
                            'updated_at' => now(),
                        ]);

                    return $this->go(
                        route('cashier.index'),
                        'success',
                        "Order #$oid put on hold."
                    );

                case 'resume':

                    $n = DB::table('orders')
                        ->where('id', $oid)
                        ->where('user_id', $uid)
                        ->where('branch_id', $branchId)
                        ->where('status', 'held')
                        ->update([
                            'status' => 'open',
                            'updated_at' => now(),
                        ]);

                    if ($n === 0) {
                        return $this->go(
                            $target,
                            'error',
                            'This order cannot be resumed.'
                        );
                    }

                    $this->ensureReceiptNumber($oid);

                    return $this->go(
                        route('cashier.index', ['order' => $oid]),
                        'success',
                        "Order #$oid resumed."
                    );

                case 'cancel':

                    $order = $this->ownOrder($oid);

                    if (
                        ! $order
                        || ! in_array($order->status, ['open', 'held'], true)
                    ) {
                        return $this->go(
                            $target,
                            'error',
                            'This order is already closed.'
                        );
                    }

                    if ($this->hasPending($oid)) {
                        return $this->go(
                            $target,
                            'error',
                            self::PAY_LOCK
                        );
                    }

                    if ($this->hasSuccess($oid)) {
                        return $this->go(
                            $target,
                            'error',
                            'This order has payments and cannot be cancelled here. Ask a manager.'
                        );
                    }

                    $n = DB::table('orders')
                        ->where('id', $oid)
                        ->where('user_id', $uid)
                        ->where('branch_id', $branchId)
                        ->whereIn('status', ['open', 'held'])
                        ->update([
                            'status' => 'cancelled',
                            'updated_at' => now(),
                        ]);

                    if ($n === 0) {
                        return $this->go(
                            $target,
                            'error',
                            'This order is already closed.'
                        );
                    }

                    return $this->go(
                        route('cashier.index'),
                        'success',
                        "Order #$oid cancelled."
                    );

                case 'pay':

                    $order = $this->ownOrder($oid);

                    if (! $order || $order->status !== 'open') {
                        return $this->go(
                            $target,
                            'error',
                            'This order is already closed.'
                        );
                    }

                    $this->ensureReceiptNumber($oid);

                    $method = (string) $request->input('method', '');

                    if ($method === 'cash') {
                        $r = $this->payCash($oid, $request);
                    } elseif ($method === 'mpesa') {
                        $r = app(PaymentService::class)->startStk(
                            $oid,
                            $uid,
                            (string) $request->input('phone_number', ''),
                            (int) $request->input('mpesa_amount', 0),
                            auth()->user()->name
                        );
                    } elseif ($method === 'credit') {
                        $r = $this->payCredit($oid, $request);
                    } else {
                        return $this->go(
                            $target,
                            'error',
                            'Choose Cash, M-Pesa or Credit.'
                        );
                    }

                    session()->put(
                        "autoprint.$oid",
                        $request->boolean('print')
                    );

                    if (! empty($r['settled'])) {
                        if ($request->boolean('print')) {
                            $to = route('cashier.index', [
                                'order' => $oid,
                                'receipt' => $oid,
                            ]);
                        } else {
                            $to = route('cashier.index');
                        }
                    } else {
                        $to = route('cashier.index', [
                            'order' => $oid,
                        ]);
                    }

                    return $this->go(
                        $to,
                        $r['ok'] ? 'success' : 'error',
                        $r['message']
                    );
            }

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {
            report($e);

            return $this->go(
                $target,
                'error',
                'Could not save. Please try again.'
            );
        }

        return redirect($target);
    }

    /* ================================================================
     | PAYMENT STATUS
     * ================================================================ */

    public function paymentStatus(Request $request)
    {
        $this->requirePermission('view sales');

        $oid = (int) $request->query('order', 0);
        $order = $this->ownOrder($oid);

        if (! $order) {
            return response()->json([
                'done' => true,
                'order_status' => null,
            ]);
        }

        return response()->json([
            'done' => ! $this->hasPending($oid),
            'order_status' => $order->status,
        ]);
    }

    /* ================================================================
     | CASH PAYMENT
     * ================================================================ */

    private function payCash(int $oid, Request $req): array
    {
        $applied = round(
            (float) str_replace(
                ',',
                '',
                (string) $req->input('cash_applied', 0)
            ),
            2
        );

        $tendered = round(
            (float) str_replace(
                ',',
                '',
                (string) $req->input('cash_tendered', 0)
            ),
            2
        );

        return DB::transaction(function () use ($oid, $applied, $tendered) {
            $o = $this->ownOrder($oid);

            if (! $o || $o->status !== 'open') {
                return $this->result(
                    false,
                    'This order is already closed.'
                );
            }

            $o = DB::table('orders')
                ->where('id', $oid)
                ->where('branch_id', $this->currentBranchId())
                ->lockForUpdate()
                ->first();

            if (! $o || $o->status !== 'open') {
                return $this->result(
                    false,
                    'This order is already closed.'
                );
            }

            if ($this->hasPending($oid)) {
                return $this->result(false, self::PAY_LOCK);
            }

            $s = $this->summary($o);
            $remaining = $s['remaining'];

            if ($applied <= 0) {
                return $this->result(false, 'Enter the cash amount.');
            }

            if ($applied > $remaining + 0.005) {
                return $this->result(
                    false,
                    'Cash is more than the balance due.'
                );
            }

            if ($tendered + 0.005 < $applied) {
                return $this->result(
                    false,
                    'Cash received is less than the amount applied.'
                );
            }

            $covers = $applied >= $remaining - 0.005;

            if ($covers) {
                $stockError = $this->deductOrderStock(
                    $oid,
                    (int) $o->user_id
                );

                if ($stockError) {
                    return $this->result(false, $stockError);
                }
            }

            if (! $covers && $tendered > $applied + 0.005) {
                return $this->result(
                    false,
                    'Change is only given when cash covers the full balance.'
                );
            }

            $change = $covers
                ? round($tendered - $applied, 2)
                : 0.0;

            DB::table('payments')->insert([
                'order_id' => $oid,
                'payment_method' => 'cash',
                'amount' => $applied,
                'status' => 'success',
                'created_at' => now(),
            ]);

            if (! $covers) {
                return [
                    'ok' => true,
                    'settled' => false,
                    'message' => 'Cash of ' . $this->money($applied)
                        . ' recorded. Balance due '
                        . $this->money($remaining - $applied) . '.',
                ];
            }

            DB::table('orders')
                ->where('id', $oid)
                ->where('branch_id', $this->currentBranchId())
                ->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'change_due' => $change,
                    'payment_method' => $s['mpesa'] > 0 ? 'split' : 'cash',
                    'updated_at' => now(),
                ]);

            return [
                'ok' => true,
                'settled' => true,
                'message' => "Order #$oid paid. Change "
                    . $this->money($change) . '.',
            ];
        });
    }

    /* ================================================================
     | CREDIT PAYMENT
     * ================================================================ */

    private function payCredit(int $oid, Request $req): array
    {
        $data = $req->validate([
            'customer_id' => [
                'required',
                'integer',
                'exists:customers,id',
            ],
            'due_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
        ]);

        return DB::transaction(function () use ($oid, $data) {
            $order = $this->ownOrder($oid);

            if (! $order || $order->status !== 'open') {
                return $this->result(
                    false,
                    'This order is already closed.'
                );
            }

            $order = DB::table('orders')
                ->where('id', $oid)
                ->where('branch_id', $this->currentBranchId())
                ->lockForUpdate()
                ->first();

            if (! $order || $order->status !== 'open') {
                return $this->result(
                    false,
                    'This order is already closed.'
                );
            }

            if ($this->hasPending($oid)) {
                return $this->result(false, self::PAY_LOCK);
            }

            $summary = $this->summary($order);
            $amount = round((float) $summary['remaining'], 2);

            if ($amount <= 0) {
                return $this->result(
                    false,
                    'There is no outstanding order balance.'
                );
            }

            $alreadyCharged = DB::table('credit_transactions')
                ->where('order_id', $oid)
                ->where('type', 'charge')
                ->exists();

            if ($alreadyCharged) {
                return $this->result(
                    false,
                    'Credit has already been recorded for this order.'
                );
            }

            $account = DB::table('credit_accounts')
                ->where('customer_id', $data['customer_id'])
                ->lockForUpdate()
                ->first();

            if (! $account || $account->status !== 'active') {
                return $this->result(
                    false,
                    'This customer does not have an active approved credit account.'
                );
            }

            $charges = (float) DB::table('credit_transactions')
                ->where('credit_account_id', $account->id)
                ->where('type', 'charge')
                ->sum('amount');

            $payments = (float) DB::table('credit_transactions')
                ->where('credit_account_id', $account->id)
                ->where('type', 'payment')
                ->sum('amount');

            $adjustments = (float) DB::table('credit_transactions')
                ->where('credit_account_id', $account->id)
                ->where('type', 'adjustment')
                ->sum('amount');

            $balance = max(
                0,
                round($charges + $adjustments - $payments, 2)
            );

            $limit = (float) $account->credit_limit;

            $available = max(
                0,
                round($limit - $balance, 2)
            );

            if ($amount > $available + 0.005) {
                return $this->result(
                    false,
                    'Insufficient available credit. Available: '
                        . $this->money($available)
                        . '. Required: '
                        . $this->money($amount)
                        . '.'
                );
            }

            $stockError = $this->deductOrderStock(
                $oid,
                (int) $order->user_id
            );

            if ($stockError) {
                return $this->result(false, $stockError);
            }

            DB::table('orders')
                ->where('id', $oid)
                ->where('branch_id', $this->currentBranchId())
                ->update([
                    'customer_id' => $data['customer_id'],
                    'updated_at' => now(),
                ]);

            DB::table('credit_transactions')->insert([
                'credit_account_id' => $account->id,
                'order_id' => $oid,
                'recorded_by' => auth()->id(),
                'type' => 'charge',
                'amount' => $amount,
                'description' => 'Credit sale for order #' . $oid,
                'reference' => 'ORDER-' . $oid,
                'due_date' => $data['due_date'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('payments')->insert([
                'order_id' => $oid,
                'payment_method' => 'credit',
                'amount' => $amount,
                'status' => 'success',
                'created_at' => now(),
            ]);

            DB::table('orders')
                ->where('id', $oid)
                ->where('branch_id', $this->currentBranchId())
                ->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'change_due' => 0,
                    'payment_method' => $summary['paid'] > 0
                        ? 'split'
                        : 'credit',
                    'updated_at' => now(),
                ]);

            return [
                'ok' => true,
                'settled' => true,
                'message' => 'Credit sale completed. '
                    . $this->money($amount)
                    . ' added to the customer credit account.',
            ];
        });
    }

    /* ================================================================
     | BRANCH STOCK DEDUCTION
     * ================================================================ */

    /**
     * Deduct stock from the branch assigned to the order.
     *
     * Must be called inside a database transaction.
     * Validates all products before making any stock changes.
     */
    private function deductOrderStock(int $oid, int $userId): ?string
    {
        $branchId = $this->currentBranchId();

        if (! $this->hasBranchStock()) {
            return 'Branch stock is not configured. Please contact your administrator.';
        }

        if (! Schema::hasColumn('orders', 'branch_id')) {
            return 'The orders.branch_id column is missing. Run tenant migrations.';
        }

        if (! Schema::hasColumn('orders', 'stock_deducted_at')) {
            return 'The orders.stock_deducted_at column is missing. Run tenant migrations.';
        }

        if (! Schema::hasColumn('products', 'stock')) {
            return 'The products.stock column is missing.';
        }

        $order = DB::table('orders')
            ->where('id', $oid)
            ->where('branch_id', $branchId)
            ->lockForUpdate()
            ->first();

        if (! $order) {
            return "Order #{$oid} does not exist in this branch.";
        }

        if ($order->stock_deducted_at !== null) {
            return null;
        }

        $items = DB::table('order_items')
            ->where('order_id', $oid)
            ->select('product_id')
            ->selectRaw('SUM(qty) as quantity')
            ->groupBy('product_id')
            ->get();

        if ($items->isEmpty()) {
            return "Order #{$oid} has no products.";
        }

        $updates = [];

        /*
         * VALIDATION PHASE
         */
        foreach ($items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = DB::table('products')
                ->where('id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if (! $product) {
                return "A product in order #{$oid} no longer exists.";
            }

            $tracksStock = ! property_exists($product, 'track_stock')
                || (bool) $product->track_stock;

            if (! $tracksStock) {
                continue;
            }

            $quantity = (float) $item->quantity;

            if ($quantity <= 0) {
                return "Invalid product quantity in order #{$oid}.";
            }

            $branchStock = $this->branchStockQuery(
                $branchId,
                (int) $product->id
            )->lockForUpdate()->first();

            if (! $branchStock) {
                return "No branch stock record exists for {$product->name} in this branch.";
            }

            $branchBefore = (float) $branchStock->quantity;
            $companyBefore = (float) $product->stock;

            if ($branchBefore < $quantity) {
                return "Insufficient branch stock for {$product->name}. "
                    . "Available: {$branchBefore}. Required: {$quantity}.";
            }

            if ($companyBefore < $quantity) {
                return "Company stock is inconsistent for {$product->name}. "
                    . "Please reconcile inventory before completing this sale.";
            }

            $updates[] = [
                'product_id' => (int) $product->id,
                'name' => $product->name,
                'quantity' => $quantity,
                'branch_before' => $branchBefore,
                'branch_after' => $branchBefore - $quantity,
                'company_before' => $companyBefore,
                'company_after' => $companyBefore - $quantity,
            ];
        }

        /*
         * DEDUCTION PHASE
         */
        foreach ($updates as $item) {
            $updated = DB::table('branch_stocks')
                ->where('branch_id', $branchId)
                ->where('product_id', $item['product_id'])
                ->where('quantity', '>=', $item['quantity'])
                ->decrement('quantity', $item['quantity'], [
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                throw new RuntimeException(
                    'Branch stock changed during checkout for '
                    . $item['name'] . '. Please retry.'
                );
            }

            $companyUpdated = DB::table('products')
                ->where('id', $item['product_id'])
                ->where('stock', '>=', $item['quantity'])
                ->decrement('stock', $item['quantity'], [
                    'updated_at' => now(),
                ]);

            if ($companyUpdated !== 1) {
                throw new RuntimeException(
                    'Company stock changed during checkout for '
                    . $item['name'] . '. Please retry.'
                );
            }

            $this->recordStockAdjustment(
                $item,
                $branchId,
                $userId,
                $oid
            );
        }

        DB::table('orders')
            ->where('id', $oid)
            ->where('branch_id', $branchId)
            ->update([
                'stock_deducted_at' => now(),
                'updated_at' => now(),
            ]);

        return null;
    }

    /**
     * Record an inventory movement without assuming optional columns exist.
     */
    private function recordStockAdjustment(
        array $item,
        int $branchId,
        int $userId,
        int $orderId
    ): void {
        if (! Schema::hasTable('stock_adjustments')) {
            return;
        }

        $columns = [
            'product_id' => $item['product_id'],
            'change' => -$item['quantity'],
            'stock_before' => $item['company_before'],
            'stock_after' => $item['company_after'],
            'reason' => 'sale',
        ];

        if (Schema::hasColumn('stock_adjustments', 'branch_id')) {
            $columns['branch_id'] = $branchId;
        }

        if (Schema::hasColumn('stock_adjustments', 'user_id')) {
            $columns['user_id'] = $userId;
        }

        if (Schema::hasColumn('stock_adjustments', 'note')) {
            $columns['note'] = "Stock deducted for order #{$orderId}";
        } elseif (Schema::hasColumn('stock_adjustments', 'notes')) {
            $columns['notes'] = "Stock deducted for order #{$orderId}";
        }

        if (Schema::hasColumn('stock_adjustments', 'created_at')) {
            $columns['created_at'] = now();
        }

        if (Schema::hasColumn('stock_adjustments', 'updated_at')) {
            $columns['updated_at'] = now();
        }

        $filtered = [];

        foreach ($columns as $column => $value) {
            if (Schema::hasColumn('stock_adjustments', $column)) {
                $filtered[$column] = $value;
            }
        }

        if ($filtered) {
            DB::table('stock_adjustments')->insert($filtered);
        }
    }

    /* ================================================================
     | RECEIPT NUMBER
     * ================================================================ */

    private function ensureReceiptNumber(int $oid): string
    {
        $order = DB::table('orders')
            ->where('id', $oid)
            ->where('branch_id', $this->currentBranchId())
            ->first(['receipt_no']);

        if (! $order) {
            throw new RuntimeException(
                "Order #{$oid} does not exist in the active branch."
            );
        }

        $existing = trim((string) ($order->receipt_no ?? ''));

        if ($existing !== '') {
            return $existing;
        }

        $generated = 'RCP-' . str_pad(
            (string) $oid,
            6,
            '0',
            STR_PAD_LEFT
        );

        DB::table('orders')
            ->where('id', $oid)
            ->where('branch_id', $this->currentBranchId())
            ->where(function ($query) {
                $query->whereNull('receipt_no')
                    ->orWhere('receipt_no', '');
            })
            ->update([
                'receipt_no' => $generated,
                'updated_at' => now(),
            ]);

        $saved = DB::table('orders')
            ->where('id', $oid)
            ->where('branch_id', $this->currentBranchId())
            ->value('receipt_no');

        return trim((string) ($saved ?: $generated));
    }

    /* ================================================================
     | ORDER ACCESS
     * ================================================================ */

    private function ownOrder(int $id): ?object
    {
        if (! $id) {
            return null;
        }

        return DB::table('orders as o')
            ->leftJoin('users as u', 'u.id', '=', 'o.user_id')
            ->where('o.id', $id)
            ->where('o.branch_id', $this->currentBranchId())
            ->where('o.user_id', auth()->id())
            ->select('o.*', 'u.name as staff')
            ->first();
    }

    private function items(int $oid)
    {
        if (! $this->ownOrder($oid)) {
            return collect();
        }

        return DB::table('order_items')
            ->where('order_id', $oid)
            ->orderBy('id')
            ->get();
    }

    /* ================================================================
     | TOTALS AND PAYMENTS
     * ================================================================ */

    private function due(object $o): float
    {
        return max(
            0.0,
            (float) $o->total - (float) $o->discount
        );
    }

    private function summary(object $o): array
    {
        $sums = DB::table('payments')
            ->where('order_id', $o->id)
            ->where('status', 'success')
            ->selectRaw('payment_method, SUM(amount) AS s')
            ->groupBy('payment_method')
            ->pluck('s', 'payment_method');

        $cash = (float) ($sums['cash'] ?? 0);
        $mpesa = (float) ($sums['mpesa'] ?? 0);

        return [
            'cash' => $cash,
            'mpesa' => $mpesa,
            'paid' => $cash + $mpesa,
            'remaining' => max(
                0.0,
                $this->due($o) - $cash - $mpesa
            ),
        ];
    }

    private function hasPending(int $oid): bool
    {
        return DB::table('payments')
            ->where('order_id', $oid)
            ->where('payment_method', 'mpesa')
            ->whereIn('status', ['pending', 'unknown'])
            ->exists();
    }

    private function hasSuccess(int $oid): bool
    {
        return DB::table('payments')
            ->where('order_id', $oid)
            ->where('status', 'success')
            ->exists();
    }

    private function editBlock(object $o): ?string
    {
        if ($o->status !== 'open') {
            return null;
        }

        if ($this->hasPending($o->id)) {
            return self::PAY_LOCK;
        }

        if ($this->hasSuccess($o->id)) {
            return 'Payment has started on this order, so it can no longer change.';
        }

        return null;
    }

    private function recalc(int $oid): void
    {
        $order = $this->ownOrder($oid);

        if (! $order || $order->status !== 'open') {
            return;
        }

        $total = (float) DB::table('order_items')
            ->where('order_id', $oid)
            ->selectRaw('COALESCE(SUM(qty * price), 0) AS t')
            ->value('t');

        $discount = min(
            (float) $order->discount,
            $total
        );

        DB::table('orders')
            ->where('id', $oid)
            ->where('branch_id', $this->currentBranchId())
            ->update([
                'total' => $total,
                'discount' => $discount,
                'updated_at' => now(),
            ]);
    }

    /* ================================================================
     | ORDER LISTS
     * ================================================================ */

    private function listOrders(string $status)
    {
        $branchId = $this->currentBranchId();

        $query = DB::table('orders as o')
            ->where('o.branch_id', $branchId)
            ->where('o.user_id', auth()->id())
            ->where('o.status', $status)
            ->select(
                'o.id',
                'o.table_no',
                'o.total',
                'o.discount',
                'o.created_at',
                'o.updated_at'
            )
            ->selectRaw(
                '(SELECT COALESCE(SUM(oi.qty), 0)
                  FROM order_items oi
                  WHERE oi.order_id = o.id) AS item_count'
            );

        if ($status === 'held') {
            $query->orderByDesc('o.updated_at');
        } else {
            $query->orderBy('o.created_at');
        }

        return $query->limit(60)->get();
    }

    private function recentPaid(int $uid)
    {
        return DB::table('orders')
            ->where('branch_id', $this->currentBranchId())
            ->where('user_id', $uid)
            ->where('status', 'paid')
            ->orderByDesc('paid_at')
            ->limit(10)
            ->get();
    }

    /* ================================================================
     | TODAY'S SALES
     * ================================================================ */

    private function today(int $uid, \Closure $money): array
    {
        $branchId = $this->currentBranchId();
        $start = now()->startOfDay();

        $t = DB::table('orders')
            ->where('branch_id', $branchId)
            ->where('user_id', $uid)
            ->where('status', 'paid')
            ->where('paid_at', '>=', $start)
            ->selectRaw(
                'COUNT(*) AS n,
                 COALESCE(SUM(total - discount), 0) AS sales'
            )
            ->first();

        $pm = DB::table('payments as p')
            ->join('orders as o', 'o.id', '=', 'p.order_id')
            ->where('o.branch_id', $branchId)
            ->where('o.user_id', $uid)
            ->where('o.status', 'paid')
            ->where('o.paid_at', '>=', $start)
            ->where('p.status', 'success')
            ->selectRaw(
                'p.payment_method AS m, SUM(p.amount) AS s'
            )
            ->groupBy('p.payment_method')
            ->pluck('s', 'm');

        $legacy = DB::table('orders as o')
            ->where('o.branch_id', $branchId)
            ->where('o.user_id', $uid)
            ->where('o.status', 'paid')
            ->where('o.paid_at', '>=', $start)
            ->whereNotExists(fn ($q) => $q
                ->select(DB::raw(1))
                ->from('payments as p')
                ->whereColumn('p.order_id', 'o.id')
                ->where('p.status', 'success'))
            ->selectRaw(
                'o.payment_method AS m,
                 SUM(o.total - o.discount) AS s'
            )
            ->groupBy('o.payment_method')
            ->pluck('s', 'm');

        $cash = (float) ($pm['cash'] ?? 0)
            + (float) ($legacy['cash'] ?? 0);

        $mpesa = (float) ($pm['mpesa'] ?? 0)
            + (float) ($legacy['mpesa'] ?? 0);

        return [
            'n' => (int) $t->n,
            'sales' => (float) $t->sales,
            'sales_fmt' => $money($t->sales),
            'cash' => $money($cash),
            'mpesa' => $money($mpesa),
        ];
    }

    /* ================================================================
     | PAYMENT BANNER
     * ================================================================ */

    private function banner(
        bool $open,
        bool $pending,
        array $sum,
        ?object $last
    ): ?array {
        if ($open && $pending) {
            return ($last->status ?? '') === 'unknown'
                ? [
                    'wait',
                    'Checking the M-Pesa payment',
                    'Please wait. Items and payment stay locked until it is confirmed.',
                ]
                : [
                    'wait',
                    'Waiting for M-Pesa PIN',
                    'Ask the customer to enter their PIN. This page updates automatically.',
                ];
        }

        if ($open && $last && $last->status === 'failed') {
            return [
                'bad',
                'M-Pesa payment not completed',
                $last->response_message ?: 'Try again or take cash.',
            ];
        }

        if ($open && $last && $last->status === 'review') {
            return [
                'bad',
                'Payment needs a manager check',
                $last->response_message ?: 'Ask a manager to check this payment.',
            ];
        }

        if ($open && $sum['paid'] > 0 && $sum['remaining'] > 0) {
            return [
                'info',
                'Part paid',
                'Balance due ' . $this->money($sum['remaining'])
                    . '. Take the rest in cash or M-Pesa. Items can no longer change.',
            ];
        }

        return null;
    }

    /* ================================================================
     | RECEIPT
     * ================================================================ */

    private function receipt(
        object $o,
        int $id,
        float $taxRate,
        string $cur
    ): array {
        $due = $this->due($o);

        $tax = $taxRate > 0
            ? $due * $taxRate / (100 + $taxRate)
            : 0.0;

        $no = $this->ensureReceiptNumber($id);

        $pays = DB::table('payments')
            ->where('order_id', $id)
            ->where('status', 'success')
            ->orderBy('id')
            ->get();

        $paid = round(
            (float) $pays->sum('amount'),
            2
        );

        $mpesaRef = $pays
            ->where('payment_method', 'mpesa')
            ->whereNotNull('mpesa_receipt')
            ->last();

        $ref = $mpesaRef
            ? (string) $mpesaRef->mpesa_receipt
            : '';

        return [
            'no' => $no,
            'due' => $due,
            'tax' => $tax,
            'items' => $this->items($id),
            'pays' => $pays,
            'isPaid' => $o->status === 'paid',
            'balance' => max(0.0, round($due - $paid, 2)),
            'qr' => $this->setting('shop_name', 'POS')
                . ' | ' . $no
                . ' | ' . $cur . ' ' . number_format($due, 2, '.', '')
                . ($ref !== '' ? ' | ' . $ref : ''),
        ];
    }

    /* ================================================================
     | GENERAL HELPERS
     * ================================================================ */

    private function tableName(Request $r): ?string
    {
        $t = mb_substr(
            trim((string) $r->input('table_no', '')),
            0,
            20
        );

        return $t !== '' ? $t : null;
    }

    private function result(bool $ok, string $message): array
    {
        return [
            'ok' => $ok,
            'settled' => false,
            'message' => $message,
        ];
    }

    private function go(
        string $to,
        string $type = 'success',
        ?string $msg = null
    ) {
        $r = redirect($to);

        return $msg
            ? $r->with('flash', [
                'type' => $type,
                'msg' => $msg,
            ])
            : $r;
    }

    private function money(float|string $v): string
    {
        return $this->setting('currency', 'KES')
            . ' ' . number_format((float) $v, 2);
    }

    private function setting(
        string $key,
        string $default = ''
    ): string {
        return (string) (
            DB::table('settings')
                ->where('key', $key)
                ->value('value') ?? $default
        );
    }
}
