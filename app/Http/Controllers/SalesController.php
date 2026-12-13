<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Support\BranchContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Builder;

class SalesController extends Controller
{
    /**
     * Get the current branch context.
     */
    private function branchContext(): BranchContext
    {
        return app(BranchContext::class);
    }

    /**
     * Apply the active branch restrictions to an Order query.
     *
     * Company Owner/Admin:
     * - Selected branch: only that branch.
     * - All Branches: company-wide sales.
     *
     * Branch Managers/Cashiers:
     * - Restricted to their assigned branch context.
     */
    private function applyBranchScope(Builder $query): Builder
    {
        $this->branchContext()->apply($query, 'branch_id');

        return $query;
    }

    /**
     * Base sales query with branch restrictions.
     */
    private function salesQuery(array $filters = []): Builder
    {
        // Branch selection must come from BranchContext,
        // never from an arbitrary URL parameter.
        unset($filters['branch_id'], $filters['branch']);

        return $this->applyBranchScope(
            Order::query()->filter($filters)
        );
    }

    /**
     * Resolve selected date period into the from/to values
     * already understood by the existing Order::filter() scope.
     */
    private function resolvedFilters(Request $request): array
    {
        $filters = $request->query();

        $preset = (string) $request->query('date_preset', '');

        $today = Carbon::today();

        if ($preset === 'today') {

            $filters['from'] = $today->toDateString();
            $filters['to'] = $today->toDateString();

        } elseif ($preset === 'yesterday') {

            $day = $today->copy()->subDay()->toDateString();

            $filters['from'] = $day;
            $filters['to'] = $day;

        } elseif ($preset === 'this_week') {

            $filters['from'] = $today->copy()
                ->startOfWeek()
                ->toDateString();

            $filters['to'] = $today->toDateString();

        } elseif ($preset === 'this_month') {

            $filters['from'] = $today->copy()
                ->startOfMonth()
                ->toDateString();

            $filters['to'] = $today->toDateString();

        } elseif ($preset === 'all') {

            unset($filters['from'], $filters['to']);

        } elseif ($preset === 'custom') {

            $validated = $request->validate([
                'from' => ['required', 'date_format:Y-m-d'],
                'to' => [
                    'required',
                    'date_format:Y-m-d',
                    'after_or_equal:from',
                ],
            ]);

            $filters['from'] = $validated['from'];
            $filters['to'] = $validated['to'];

        } elseif ($request->filled('from') || $request->filled('to')) {

            // Preserve compatibility with URLs using from/to directly.
            $validated = $request->validate([
                'from' => ['nullable', 'date_format:Y-m-d'],
                'to' => [
                    'nullable',
                    'date_format:Y-m-d',
                    'after_or_equal:from',
                ],
            ]);

            $filters = array_merge(
                $filters,
                Arr::only($validated, ['from', 'to'])
            );
        }

        unset(
            $filters['page'],
            $filters['date_preset'],
            $filters['branch_id'],
            $filters['branch']
        );

        return $filters;
    }

    /**
     * Sales management page.
     */
    public function index(Request $request)
    {
        $filters = $this->resolvedFilters($request);

        /*
         * SALES LIST
         *
         * Automatically respects the global branch switcher.
         */
        $orders = $this->salesQuery($filters)
            ->with([
                'user',
                'customer',
            ])
            ->latest()
            ->paginate(25)
            ->withQueryString();

        /*
         * SALES SUMMARY
         *
         * Summary uses exactly the same branch and filter restrictions
         * as the sales listing.
         */
        $summaryQuery = $this->salesQuery($filters);

        // Default summary shows paid sales unless a status is selected.
        if (! $request->filled('status')) {
            $summaryQuery->where('status', 'paid');
        }

        $summary = $summaryQuery
            ->selectRaw(
                'COUNT(*) as orders,
                 COALESCE(SUM(total), 0) as revenue,
                 COALESCE(SUM(discount), 0) as discounts,
                 COALESCE(SUM(tax), 0) as tax'
            )
            ->first();

        /*
         * CASHIER FILTER
         *
         * When an individual branch is selected, show cashiers
         * assigned to that branch.
         *
         * All Branches shows company cashiers.
         */
        $cashiersQuery = User::query()
            ->orderBy('name');

        $selectedBranchId = $this->branchContext()->id();

        if ($selectedBranchId !== null) {
            $cashiersQuery->whereHas('branches', function ($query) use ($selectedBranchId) {
                $query->where('branches.id', $selectedBranchId);
            });
        }

        $cashiers = $cashiersQuery->get([
            'id',
            'name',
        ]);

        return view('trade.sales.index', [
            'orders' => $orders,
            'summary' => $summary,
            'cashiers' => $cashiers,

            // Branch context available to the Blade view.
            'branches' => $this->branchContext()->availableBranches(),
            'selectedBranchId' => $selectedBranchId,
            'selectedBranch' => $this->branchContext()->branch(),
            'isAllBranches' => $this->branchContext()->isAll(),
        ]);
    }

    /**
     * View a sale.
     *
     * Prevent users from opening sales belonging to branches
     * outside their permitted branch context.
     */
    public function show(Order $order)
    {
        $query = Order::query();

        $this->applyBranchScope($query);

        // Re-fetch the order through the authorized branch query.
        $order = $query
            ->whereKey($order->getKey())
            ->with([
                'items',
                'payments',
                'user',
                'customer',
            ])
            ->firstOrFail();

        return view('trade.sales.show', [
            'order' => $order,
        ]);
    }

    /**
     * Export filtered sales to CSV.
     */
    public function export(Request $request)
    {
        $filters = $this->resolvedFilters($request);

        /*
         * Export uses the same branch restrictions as the sales page.
         */
        $rows = $this->salesQuery($filters)
            ->with([
                'user',
                'customer',
            ])
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($rows) {

            $out = fopen('php://output', 'w');

            // CSV headings.
            fputcsv($out, [
                'Receipt',
                'Date',
                'Branch ID',
                'Cashier',
                'Customer',
                'Status',
                'Subtotal',
                'Discount',
                'Tax',
                'Total',
            ]);

            foreach ($rows as $order) {

                fputcsv($out, [
                    $order->receipt_no,
                    $order->created_at?->format('Y-m-d H:i') ?? '',
                    $order->branch_id,
                    $order->user->name ?? '',
                    $order->customer->name ?? '',
                    $order->status,
                    $order->subtotal,
                    $order->discount,
                    $order->tax,
                    $order->total,
                ]);
            }

            fclose($out);

        }, 'sales-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export filtered sales to PDF.
     */
    public function exportPdf(Request $request)
    {
        $filters = $this->resolvedFilters($request);

        /*
         * PDF export respects the selected branch.
         */
        $orders = $this->salesQuery($filters)
            ->with([
                'user',
                'customer',
            ])
            ->latest()
            ->get();

        $filename = 'sales-' . now()->format('Ymd-His') . '.pdf';

        return Pdf::loadView('trade.sales.pdf', [
            'orders' => $orders,
            'filters' => $filters,
            'generatedAt' => now(),

            // Branch information for the PDF.
            'selectedBranch' => $this->branchContext()->branch(),
            'selectedBranchId' => $this->branchContext()->id(),
            'isAllBranches' => $this->branchContext()->isAll(),
        ])
            ->setPaper('a4', 'landscape')
            ->stream($filename);
    }
}
