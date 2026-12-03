<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class SalesController extends Controller
{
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
            $filters['from'] = $today->copy()->startOfWeek()->toDateString();
            $filters['to'] = $today->toDateString();

        } elseif ($preset === 'this_month') {
            $filters['from'] = $today->copy()->startOfMonth()->toDateString();
            $filters['to'] = $today->toDateString();

        } elseif ($preset === 'all') {
            unset($filters['from'], $filters['to']);

        } elseif ($preset === 'custom') {
            $validated = $request->validate([
                'from' => ['required', 'date_format:Y-m-d'],
                'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
            ]);

            $filters['from'] = $validated['from'];
            $filters['to'] = $validated['to'];

        } elseif ($request->filled('from') || $request->filled('to')) {
            // Preserve compatibility with URLs using from/to directly.
            $validated = $request->validate([
                'from' => ['nullable', 'date_format:Y-m-d'],
                'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            ]);

            $filters = array_merge(
                $filters,
                Arr::only($validated, ['from', 'to'])
            );
        }

        unset($filters['page'], $filters['date_preset']);

        return $filters;
    }

    /**
     * Sales management page.
     */
    public function index(Request $request)
    {
        $filters = $this->resolvedFilters($request);

        $orders = Order::with(['user', 'customer'])
            ->filter($filters)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        // Summary defaults to paid sales unless a status is selected.
        $summaryQuery = Order::filter($filters);

        if (! $request->filled('status')) {
            $summaryQuery->where('status', 'paid');
        }

        $summary = $summaryQuery->selectRaw(
            'COUNT(*) as orders,
             COALESCE(SUM(total),0) as revenue,
             COALESCE(SUM(discount),0) as discounts,
             COALESCE(SUM(tax),0) as tax'
        )->first();

        return view('trade.sales.index', [
            'orders' => $orders,
            'summary' => $summary,
            'cashiers' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * View a sale.
     */
    public function show(Order $order)
    {
        return view('trade.sales.show', [
            'order' => $order->load([
                'items',
                'payments',
                'user',
                'customer',
            ]),
        ]);
    }

    /**
     * Export filtered sales to CSV.
     */
    public function export(Request $request)
    {
        $filters = $this->resolvedFilters($request);

        $rows = Order::with(['user', 'customer'])
            ->filter($filters)
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Receipt',
                'Date',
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

        $orders = Order::with(['user', 'customer'])
            ->filter($filters)
            ->latest()
            ->get();

        $filename = 'sales-' . now()->format('Ymd-His') . '.pdf';

        return Pdf::loadView('trade.sales.pdf', [
            'orders' => $orders,
            'filters' => $filters,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->stream($filename);
    }
}