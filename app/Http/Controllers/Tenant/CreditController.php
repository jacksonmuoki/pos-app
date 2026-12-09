<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CreditController extends Controller
{
    /**
     * Display all credit accounts and their outstanding balances.
     */
    public function index()
    {
        $accounts = DB::table('credit_accounts')
            ->join('customers', 'customers.id', '=', 'credit_accounts.customer_id')
            ->leftJoinSub(
                DB::table('credit_transactions')
                    ->select('credit_account_id')
                    ->selectRaw("
                        SUM(
                            CASE
                                WHEN type IN ('charge', 'adjustment') THEN amount
                                WHEN type = 'payment' THEN -amount
                                ELSE 0
                            END
                        ) AS balance
                    ")
                    ->groupBy('credit_account_id'),
                'balances',
                'balances.credit_account_id',
                '=',
                'credit_accounts.id'
            )
            ->select(
                'credit_accounts.*',
                'customers.name',
                'customers.phone'
            )
            ->selectRaw('GREATEST(COALESCE(balances.balance, 0), 0) AS balance')
            ->orderBy('customers.name')
            ->get();

        return view('credit.index', compact('accounts'));
    }

    /**
     * Display the credit account creation form.
     */
    public function create()
    {
        $customers = DB::table('customers')
            ->whereNotIn('id', function ($query) {
                $query->select('customer_id')
                    ->from('credit_accounts');
            })
            ->orderBy('name')
            ->get();

        return view('credit.create', compact('customers'));
    }

    /**
     * Create a credit account for a customer.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => [
                'required',
                'integer',
                'exists:customers,id',
                'unique:credit_accounts,customer_id',
            ],
            'credit_limit' => [
                'required',
                'numeric',
                'min:0',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::table('credit_accounts')->insert([
            'customer_id' => $data['customer_id'],
            'credit_limit' => $data['credit_limit'],
            'notes' => $data['notes'] ?? null,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('credit.index')
            ->with('success', 'Credit account created successfully.');
    }

    /**
     * Display a credit account and its transaction history.
     */
    public function show(int $id)
    {
        $account = DB::table('credit_accounts')
            ->join('customers', 'customers.id', '=', 'credit_accounts.customer_id')
            ->where('credit_accounts.id', $id)
            ->select(
                'credit_accounts.*',
                'customers.name',
                'customers.phone',
                'customers.email'
            )
            ->first();

        abort_unless($account, 404);

        $account->balance = $this->balance($id);

        $transactions = DB::table('credit_transactions')
            ->where('credit_account_id', $id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('credit.show', compact('account', 'transactions'));
    }

    /**
     * Record a new credit charge.
     */
    public function charge(Request $request, int $id)
    {
        $data = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'description' => [
                'required',
                'string',
                'max:255',
            ],
            'reference' => [
                'nullable',
                'string',
                'max:100',
            ],
            'due_date' => [
                'nullable',
                'date',
            ],
        ]);

        $result = DB::transaction(function () use ($id, $data) {
            $account = DB::table('credit_accounts')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($account, 404);

            if ($account->status !== 'active') {
                return 'inactive';
            }

            $currentBalance = $this->balance($id);
            $amount = (float) $data['amount'];

            if (round($currentBalance + $amount, 2) > (float) $account->credit_limit) {
                return 'limit';
            }

            DB::table('credit_transactions')->insert([
                'credit_account_id' => $id,
                'recorded_by' => auth()->id(),
                'type' => 'charge',
                'amount' => $data['amount'],
                'description' => $data['description'],
                'reference' => $data['reference'] ?? null,
                'due_date' => $data['due_date'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'inactive') {
            return back()->with('error', 'This credit account is not active.');
        }

        if ($result === 'limit') {
            return back()->with(
                'error',
                'This transaction exceeds the customer credit limit.'
            );
        }

        return back()->with('success', 'Credit charge recorded.');
    }

    /**
     * Record a customer repayment.
     */
    public function repayment(Request $request, int $id)
    {
        $data = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'payment_method' => [
                'required',
                Rule::in(['cash', 'mpesa', 'bank']),
            ],
            'reference' => [
                'nullable',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $result = DB::transaction(function () use ($id, $data) {
            $account = DB::table('credit_accounts')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($account, 404);

            $currentBalance = $this->balance($id);
            $amount = (float) $data['amount'];

            if ($amount > $currentBalance) {
                return 'exceeds_balance';
            }

            DB::table('credit_transactions')->insert([
                'credit_account_id' => $id,
                'recorded_by' => auth()->id(),
                'type' => 'payment',
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'reference' => $data['reference'] ?? null,
                'description' => $data['description'] ?? 'Customer repayment',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'exceeds_balance') {
            return back()->with(
                'error',
                'Repayment cannot exceed the outstanding balance.'
            );
        }

        return back()->with('success', 'Repayment recorded successfully.');
    }

    /**
     * Activate or block a credit account.
     */
    public function toggleStatus(int $id)
    {
        DB::transaction(function () use ($id) {
            $account = DB::table('credit_accounts')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($account, 404);

            DB::table('credit_accounts')
                ->where('id', $id)
                ->update([
                    'status' => $account->status === 'active'
                        ? 'blocked'
                        : 'active',
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Credit account status updated.');
    }

    /**
     * Calculate the outstanding balance for one account.
     */
    private function balance(int $accountId): float
    {
        $charges = DB::table('credit_transactions')
            ->where('credit_account_id', $accountId)
            ->where('type', 'charge')
            ->sum('amount');

        $payments = DB::table('credit_transactions')
            ->where('credit_account_id', $accountId)
            ->where('type', 'payment')
            ->sum('amount');

        $adjustments = DB::table('credit_transactions')
            ->where('credit_account_id', $accountId)
            ->where('type', 'adjustment')
            ->sum('amount');

        return max(
            0,
            round(
                (float) $charges
                + (float) $adjustments
                - (float) $payments,
                2
            )
        );
    }
}
