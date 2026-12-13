<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public const RANGES = [
        'today' => 'Today',
        '7d'    => 'Last 7 days',
        '30d'   => 'Last 30 days',
        'month' => 'This month',
    ];

    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user && $user->isActive(), 403);

        /*
|--------------------------------------------------------------------------
| Resolve permitted branch selection
|--------------------------------------------------------------------------
*/

$isOwner = $user->isCompanyOwner();
$isAdmin = $user->hasRole('admin', 'web');
$canSelectAll = $isOwner || $isAdmin;

$availableBranches = collect();

if (Schema::hasTable('branches')) {
    $branchQuery = Branch::query()
        ->where('is_active', true)
        ->orderByDesc('is_main')
        ->orderBy('name');

    if (!$canSelectAll) {
        if (Schema::hasTable('branch_user')) {
            $branchQuery->whereIn('id', function ($query) use ($user) {
                $query->select('branch_id')
                    ->from('branch_user')
                    ->where('user_id', $user->getKey());
            });
        } else {
            // Never expose unassigned branches to ordinary staff.
            $branchQuery->whereRaw('1 = 0');
        }
    }

    $availableBranches = $branchQuery->get();
}

$storedBranch = $request->session()->get('current_branch_id');

$branchId = null;
$branchName = 'All Branches';
$isAllBranches = false;

if ($canSelectAll && (string) $storedBranch === 'all') {
    $isAllBranches = true;
} else {
    $selectedBranch = $availableBranches->first(
        fn ($branch) => (string) $branch->id === (string) $storedBranch
    );

    if (!$selectedBranch) {
        $selectedBranch = $availableBranches->firstWhere('is_main', true)
            ?? $availableBranches->first();
    }

    if ($selectedBranch) {
        $branchId = (int) $selectedBranch->id;
        $branchName = $selectedBranch->name;

        $request->session()->put('current_branch_id', $branchId);
    } else {
        $request->session()->forget('current_branch_id');

        if (!$canSelectAll) {
            abort(403, 'You have not been assigned to an active branch.');
        }
    }
}

if ($isAllBranches) {
    $branchName = 'All Branches';
}

        /*
        |--------------------------------------------------------------------------
        | Date range
        |--------------------------------------------------------------------------
        */

        $range = array_key_exists(
            (string) $request->query('range'),
            self::RANGES
        )
            ? (string) $request->query('range')
            : 'today';

        [$from, $to] = $this->bounds($range);

        $days = (int) $from->diffInDays($to->copy()->startOfDay()) + 1;

        $prevFrom = $from->copy()->subDays($days);
        $prevTo = $from->copy()->subSecond();

        /*
        |--------------------------------------------------------------------------
        | Main sales summary and comparison
        |--------------------------------------------------------------------------
        */

        $s = $this->summary($from, $to, $branchId);
        $ps = $this->summary($prevFrom, $prevTo, $branchId);

        $delta = fn ($now, $before) =>
            $before > 0
                ? round(($now - $before) / $before * 100, 1)
                : null;

        /*
        |--------------------------------------------------------------------------
        | Payment mix
        |--------------------------------------------------------------------------
        */

        $split = DB::table('payments as p')
            ->join('orders as o', 'o.id', '=', 'p.order_id')
            ->where('o.status', 'paid')
            ->whereBetween('o.paid_at', [$from, $to])
            ->where('p.status', 'success');

        $this->applyBranchFilter($split, 'orders', 'o', $branchId);

        $split = $split
            ->selectRaw('p.payment_method AS m, SUM(p.amount) AS s')
            ->groupBy('p.payment_method')
            ->pluck('s', 'm');

        $cash = (float) ($split['cash'] ?? 0);
        $mpesa = (float) ($split['mpesa'] ?? 0);

        /*
        |--------------------------------------------------------------------------
        | Sales trend
        |--------------------------------------------------------------------------
        */

        $grain = $days <= 1
            ? 'HOUR(paid_at)'
            : 'DATE(paid_at)';

        $raw = $this->paid($from, $to, $branchId)
            ->selectRaw("$grain AS k, SUM(total - discount) AS s")
            ->groupBy('k')
            ->pluck('s', 'k');

        $trend = [];

        if ($days <= 1) {
            for ($h = 0; $h < 24; $h++) {
                $trend[] = [
                    'label' => sprintf('%02d', $h),
                    'value' => (float) ($raw[$h] ?? 0),
                ];
            }
        } else {
            foreach (CarbonPeriod::create($from, '1 day', $to) as $d) {
                $trend[] = [
                    'label' => $d->format($days > 14 ? 'j M' : 'D j'),
                    'value' => (float) ($raw[$d->toDateString()] ?? 0),
                ];
            }
        }

        $trendMax = max(1, max(array_column($trend, 'value')));

        /*
        |--------------------------------------------------------------------------
        | Estimated gross profit
        |--------------------------------------------------------------------------
        */

        $margin = $this->itemsQuery($from, $to, $branchId)
            ->selectRaw(
                'COALESCE(SUM(oi.qty * oi.price),0) AS revenue,
                 COALESCE(SUM(oi.qty * COALESCE(p.cost,0)),0) AS cost'
            )
            ->first();

        $revenue = (float) $margin->revenue;
        $profit = $revenue - (float) $margin->cost;

        $marginPct = $revenue > 0
            ? round($profit / $revenue * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Top-selling products
        |--------------------------------------------------------------------------
        */

        $topProducts = $this->itemsQuery($from, $to, $branchId)
            ->groupBy('oi.name')
            ->selectRaw(
                'oi.name,
                 SUM(oi.qty) AS qty,
                 SUM(oi.qty * oi.price) AS revenue'
            )
            ->orderByDesc('revenue')
            ->limit(6)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Top cashiers
        |--------------------------------------------------------------------------
        */

        $cashiersQuery = DB::table('orders as o')
            ->join('users as u', 'u.id', '=', 'o.user_id')
            ->where('o.status', 'paid')
            ->whereBetween('o.paid_at', [$from, $to]);

        $this->applyBranchFilter($cashiersQuery, 'orders', 'o', $branchId);

        $cashiers = $cashiersQuery
            ->groupBy('u.id', 'u.name')
            ->selectRaw(
                'u.name,
                 COUNT(*) AS orders,
                 SUM(o.total - o.discount) AS sales'
            )
            ->orderByDesc('sales')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Recent sales
        |--------------------------------------------------------------------------
        */

        $recentSales = $this->paid($from, $to, $branchId)
            ->orderByDesc('paid_at')
            ->limit(8)
            ->get([
                'id',
                'total',
                'discount',
                'payment_method',
                'paid_at',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Pending M-Pesa payments
        |--------------------------------------------------------------------------
        */

        $pendingQuery = DB::table('payments as p')
            ->join('orders as o', 'o.id', '=', 'p.order_id')
            ->where('p.payment_method', 'mpesa')
            ->whereIn('p.status', ['pending', 'unknown']);

        $this->applyBranchFilter($pendingQuery, 'orders', 'o', $branchId);

        $pendingMpesa = $pendingQuery->count();

        /*
        |--------------------------------------------------------------------------
        | Open and held orders
        |--------------------------------------------------------------------------
        */

        $openQuery = DB::table('orders');
        $this->applyBranchFilter($openQuery, 'orders', 'orders', $branchId);
        $openCount = (clone $openQuery)->where('status', 'open')->count();

        $heldQuery = DB::table('orders');
        $this->applyBranchFilter($heldQuery, 'orders', 'orders', $branchId);

        $heldCount = (clone $heldQuery)->where('status', 'held')->count();

        $heldOrders = $heldQuery
            ->where('status', 'held')
            ->orderBy('created_at')
            ->limit(5)
            ->get([
                'id',
                'table_no',
                'total',
                'discount',
                'created_at',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Inventory by branch
        |--------------------------------------------------------------------------
        |
        | When branch_stocks exists, inventory is calculated from its
        | branch-specific stock records instead of products.stock.
        |
        */

        $hasBranchStocks = Schema::hasTable('branch_stocks')
            && Schema::hasColumn('branch_stocks', 'branch_id')
            && Schema::hasColumn('branch_stocks', 'product_id');

        $stockColumn = null;

        if ($hasBranchStocks) {
            if (Schema::hasColumn('branch_stocks', 'stock')) {
                $stockColumn = 'stock';
            } elseif (Schema::hasColumn('branch_stocks', 'quantity')) {
                $stockColumn = 'quantity';
            }
        }

        $products = DB::table('products as products')
            ->where('products.active', 1);

        if ($hasBranchStocks && $stockColumn) {
            $stockSubquery = DB::table('branch_stocks')
                ->select('product_id')
                ->selectRaw("COALESCE(SUM($stockColumn), 0) AS branch_stock")
                ->groupBy('product_id');

            if ($branchId !== null) {
                $stockSubquery->where('branch_id', $branchId);
            }

            $products->leftJoinSub(
                $stockSubquery,
                'bs',
                'bs.product_id',
                '=',
                'products.id'
            );

            $stockExpression = 'COALESCE(bs.branch_stock, 0)';

            $productCount = (clone $products)->count('products.id');

            $outCount = (clone $products)
                ->whereRaw("$stockExpression <= 0")
                ->count('products.id');

            $lowCount = (clone $products)
                ->whereRaw("$stockExpression > 0")
                ->whereRaw("$stockExpression <= products.reorder_level")
                ->count('products.id');

            $stockValue = (float) (clone $products)
                ->selectRaw(
                    "COALESCE(SUM(($stockExpression) * products.cost), 0) AS v"
                )
                ->value('v');

            $stockAlerts = (clone $products)
                ->whereRaw("$stockExpression <= products.reorder_level")
                ->orderByRaw($stockExpression . ' ASC')
                ->limit(8)
                ->get([
                    'products.id',
                    'products.name',
                    'products.reorder_level',
                ])
                ->map(function ($product) use ($stockExpression, $branchId) {
                    $product->stock = (float) (
                        $product->branch_stock
                        ?? 0
                    );

                    return $product;
                });

            // Include the computed stock in the alert records.
            $stockAlerts = (clone $products)
    ->whereRaw("$stockExpression <= products.reorder_level")
    ->orderByRaw($stockExpression . ' ASC')
    ->limit(8)
    ->select([
        'products.id',
        'products.name',
        'products.reorder_level',
    ])
    ->selectRaw("$stockExpression AS stock")
    ->get();

        } elseif ($branchId === null) {
            // Legacy/global inventory when branch stock has not been set up.
            $productCount = (clone $products)->count();

            $outCount = (clone $products)
                ->where('products.stock', '<=', 0)
                ->count();

            $lowCount = (clone $products)
                ->where('products.stock', '>', 0)
                ->whereColumn('products.stock', '<=', 'products.reorder_level')
                ->count();

            $stockValue = (float) (clone $products)
                ->selectRaw('COALESCE(SUM(products.stock * products.cost),0) AS v')
                ->value('v');

            $stockAlerts = (clone $products)
                ->whereColumn('products.stock', '<=', 'products.reorder_level')
                ->orderBy('products.stock')
                ->limit(8)
                ->get([
                    'products.id',
                    'products.name',
                    'products.stock',
                    'products.reorder_level',
                ]);

        } else {
            // Do not display company-wide inventory as if it belonged
            // to an individual branch when branch stock is unavailable.
            $productCount = 0;
            $outCount = 0;
            $lowCount = 0;
            $stockValue = 0;
            $stockAlerts = collect();
        }

        /*
        |--------------------------------------------------------------------------
        | Purchases
        |--------------------------------------------------------------------------
        */

        $purch = (object) [
            'n' => 0,
            's' => 0,
        ];

        if (Schema::hasTable('purchases')) {
            $purchaseDateColumn = Schema::hasColumn('purchases', 'purchase_date')
                ? 'purchase_date'
                : (Schema::hasColumn('purchases', 'purchased_at')
                    ? 'purchased_at'
                    : null);

            if ($purchaseDateColumn) {
                $purchaseQuery = DB::table('purchases')
                    ->whereBetween(
                        $purchaseDateColumn,
                        [$from->toDateString(), $to->toDateString()]
                    );

                $this->applyBranchFilter(
                    $purchaseQuery,
                    'purchases',
                    'purchases',
                    $branchId
                );

                $purch = $purchaseQuery
                    ->selectRaw('COUNT(*) AS n, COALESCE(SUM(total),0) AS s')
                    ->first();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Stock adjustments
        |--------------------------------------------------------------------------
        */

        $adjustments = 0;

        if (Schema::hasTable('stock_adjustments')) {
            $adjustmentQuery = DB::table('stock_adjustments')
                ->whereBetween('created_at', [$from, $to]);

            $this->applyBranchFilter(
                $adjustmentQuery,
                'stock_adjustments',
                'stock_adjustments',
                $branchId
            );

            $adjustments = $adjustmentQuery->count();
        }

        /*
        |--------------------------------------------------------------------------
        | Staff count
        |--------------------------------------------------------------------------
        */

        $staffQuery = DB::table('users')
            ->where('active', 1);

        if (
            $branchId !== null
            && Schema::hasTable('branch_user')
        ) {
            $staffQuery->whereIn('id', function ($query) use ($branchId) {
                $query->select('user_id')
                    ->from('branch_user')
                    ->where('branch_id', $branchId);
            });
        }

        $staffCount = $staffQuery->count();

        /*
        |--------------------------------------------------------------------------
        | Recent activity
        |--------------------------------------------------------------------------
        */

        $activity = collect();

        if (Schema::hasTable('activity_logs')) {
            $activityQuery = DB::table('activity_logs as a')
                ->leftJoin('users as u', 'u.id', '=', 'a.user_id');

            $this->applyBranchFilter(
                $activityQuery,
                'activity_logs',
                'a',
                $branchId
            );

            $activity = $activityQuery
                ->orderByDesc('a.created_at')
                ->limit(8)
                ->get([
                    'a.action',
                    'a.description',
                    'a.created_at',
                    'u.name as user_name',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Greeting
        |--------------------------------------------------------------------------
        */

        $hour = (int) now()->format('G');

        $greeting = $hour < 12
            ? 'morning'
            : ($hour < 17 ? 'afternoon' : 'evening');

        /*
        |--------------------------------------------------------------------------
        | Dashboard response
        |--------------------------------------------------------------------------
        */

        $currency = (string) ($currency ?? self::setting('currency', 'KES'));

$money = function ($amount) use ($currency) {
    return $currency . ' ' . number_format((float) $amount, 2);
};

        return view('dashboard', [
            'firstName' => explode(' ', trim($user->name ?? 'User'))[0],
            'greeting' => $greeting,

            'ranges' => self::RANGES,
            'range' => $range,
            'rangeLabel' => self::RANGES[$range],

            'money' => $money,
            'canStaff' => $user->can('manage staff'),
            'has' => fn ($name) => Route::has($name),

            // Branch context
            'availableBranches' => $availableBranches,
            'selectedBranchId' => $branchId,
            'selectedBranchName' => $branchName,
            'branchName' => $branchName,
            'isAllBranches' => $isAllBranches,
            'canSelectAllBranches' => $canSelectAll,

            // Sales summary
            's' => $s,
            'dSales' => $delta($s['sales'], $ps['sales']),
            'dOrders' => $delta($s['orders'], $ps['orders']),
            'dAvg' => $delta($s['avg'], $ps['avg']),
            'discounts' => $s['discounts'],

            // Payment mix
            'cash' => $cash,
            'mpesa' => $mpesa,
            'cashPct' => ($cash + $mpesa) > 0
                ? round($cash / ($cash + $mpesa) * 100)
                : 0,

            // Sales trend
            'trend' => $trend,
            'trendMax' => $trendMax,

            // Profitability
            'revenue' => $revenue,
            'profit' => $profit,
            'marginPct' => $marginPct,

            // Sales details
            'topProducts' => $topProducts,
            'cashiers' => $cashiers,
            'recentSales' => $recentSales,

            // Operational state
            'pendingMpesa' => $pendingMpesa,
            'openCount' => $openCount,
            'heldCount' => $heldCount,
            'heldOrders' => $heldOrders,

            // Inventory
            'productCount' => $productCount,
            'outCount' => $outCount,
            'lowCount' => $lowCount,
            'stockValue' => $stockValue,
            'stockAlerts' => $stockAlerts,

            // Other operations
            'purchases' => $purch,
            'adjustments' => $adjustments,
            'staffCount' => $staffCount,
            'activity' => $activity,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Branch filter helper
    |--------------------------------------------------------------------------
    |
    | A null branch ID means All Branches.
    | If a branch-specific table has no branch_id column, return no rows
    | rather than accidentally showing company-wide data as branch data.
    |
    */

    private function applyBranchFilter(
        $query,
        string $table,
        string $alias,
        ?int $branchId
    ): void {
        if ($branchId === null) {
            return;
        }

        if (!Schema::hasColumn($table, 'branch_id')) {
            $query->whereRaw('1 = 0');

            return;
        }

        $query->where($alias . '.branch_id', $branchId);
    }

    private function bounds(string $range): array
    {
        return match ($range) {
            '7d' => [
                now()->subDays(6)->startOfDay(),
                now()->endOfDay(),
            ],
            '30d' => [
                now()->subDays(29)->startOfDay(),
                now()->endOfDay(),
            ],
            'month' => [
                now()->startOfMonth(),
                now()->endOfDay(),
            ],
            default => [
                now()->startOfDay(),
                now()->endOfDay(),
            ],
        };
    }

    private function paid(
        Carbon $from,
        Carbon $to,
        ?int $branchId = null
    ) {
        $query = DB::table('orders')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$from, $to]);

        $this->applyBranchFilter(
            $query,
            'orders',
            'orders',
            $branchId
        );

        return $query;
    }

    private function itemsQuery(
        Carbon $from,
        Carbon $to,
        ?int $branchId = null
    ) {
        $query = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->leftJoin('products as p', 'p.id', '=', 'oi.product_id')
            ->where('o.status', 'paid')
            ->whereBetween('o.paid_at', [$from, $to]);

        $this->applyBranchFilter(
            $query,
            'orders',
            'o',
            $branchId
        );

        return $query;
    }

    private function summary(
        Carbon $from,
        Carbon $to,
        ?int $branchId = null
    ): array {
        $r = $this->paid($from, $to, $branchId)
            ->selectRaw(
                'COUNT(*) AS orders,
                 COALESCE(SUM(total - discount),0) AS sales,
                 COALESCE(SUM(discount),0) AS discounts'
            )
            ->first();

        $orders = (int) $r->orders;
        $sales = (float) $r->sales;

        return [
            'orders' => $orders,
            'sales' => $sales,
            'discounts' => (float) $r->discounts,
            'avg' => $orders ? $sales / $orders : 0.0,
        ];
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
