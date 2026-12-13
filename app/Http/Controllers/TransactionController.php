<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Support\BranchContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Get the global branch context.
     */
    private function branchContext(): BranchContext
    {
        return app(BranchContext::class);
    }

    /**
     * Apply branch restrictions through the related order.
     *
     * Payments belong to orders, so branch filtering must use
     * the order's branch_id rather than assuming payments have
     * their own branch_id column.
     */
    private function applyBranchScope(Builder $query): Builder
    {
        $branchContext = $this->branchContext();

        $query->whereHas('order', function (Builder $orderQuery) use ($branchContext) {
            $branchContext->apply($orderQuery, 'branch_id');
        });

        return $query;
    }

    /**
     * Build the filtered transaction query.
     */
    private function transactionsQuery(array $filters = []): Builder
    {
        // Never allow URL parameters to override global branch context.
        unset($filters['branch_id'], $filters['branch']);

        $query = Payment::query()->filter($filters);

        return $this->applyBranchScope($query);
    }

    /**
     * Transaction management page.
     */
    public function index(Request $request)
    {
        $filters = $request->query();

        unset(
            $filters['page'],
            $filters['branch_id'],
            $filters['branch']
        );

        /*
         * TRANSACTION LIST
         *
         * Respects the global branch selection.
         */
        $payments = $this->transactionsQuery($filters)
            ->with([
                'order',
            ])
            ->latest()
            ->paginate(25)
            ->withQueryString();

        /*
         * TRANSACTION TOTALS
         *
         * Uses the same branch and filters as the transaction list.
         */
        $totals = $this->transactionsQuery($filters)
            ->selectRaw(
                'status,
                 COUNT(*) as count,
                 COALESCE(SUM(amount), 0) as amount'
            )
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return view('trade.transactions.index', [
            'payments' => $payments,
            'totals' => $totals,

            // Global branch context.
            'branches' => $this->branchContext()->availableBranches(),
            'selectedBranchId' => $this->branchContext()->id(),
            'selectedBranch' => $this->branchContext()->branch(),
            'isAllBranches' => $this->branchContext()->isAll(),
        ]);
    }

    /**
     * Export filtered transactions to CSV.
     */
    public function export(Request $request)
    {
        $filters = $request->query();

        unset(
            $filters['page'],
            $filters['branch_id'],
            $filters['branch']
        );

        /*
         * Export only transactions belonging to orders
         * accessible in the current branch context.
         */
        $rows = $this->transactionsQuery($filters)
            ->with([
                'order',
            ])
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($rows) {

            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Date',
                'Receipt',
                'Branch ID',
                'Method',
                'Phone',
                'Amount',
                'Status',
                'Reference',
                'Provider reference',
            ]);

            foreach ($rows as $payment) {

                fputcsv($out, [
                    $payment->created_at?->format('Y-m-d H:i') ?? '',
                    $payment->order?->receipt_no ?? '',
                    $payment->order?->branch_id ?? '',
                    $payment->method ?? '',
                    $payment->phone ?? '',
                    $payment->amount ?? 0,
                    $payment->status ?? '',
                    $payment->external_reference ?? '',
                    $payment->provider_reference ?? '',
                ]);
            }

            fclose($out);

        }, 'transactions-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
