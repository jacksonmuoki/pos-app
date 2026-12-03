<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Validate selected reporting dates.
        $validated = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $from = Carbon::parse(
            $validated['from'] ?? now()->startOfMonth()->toDateString()
        )->startOfDay();

        $to = Carbon::parse(
            $validated['to'] ?? now()->toDateString()
        )->endOfDay();

        if ($from->gt($to)) {
            return redirect()
                ->route('reports.index')
                ->with('error', 'The start date cannot be after the end date.');
        }

        // Previous period: same number of calendar days as selected period.
        $periodDays = $from->copy()->startOfDay()
            ->diffInDays($to->copy()->startOfDay()) + 1;

        $previousTo = $from->copy()->subSecond()->endOfDay();
        $previousFrom = $previousTo->copy()
            ->subDays($periodDays - 1)
            ->startOfDay();

        // Paid orders for the selected period.
        $paidOrders = fn () => DB::table('orders')
            ->where('status', 'paid')
            ->whereBetween('created_at', [$from, $to]);

        // Previous-period paid orders.
        $previousPaidOrders = fn () => DB::table('orders')
            ->where('status', 'paid')
            ->whereBetween('created_at', [$previousFrom, $previousTo]);

        // Reusable sales summary.
        $getSalesSummary = function ($query) {
            return $query->selectRaw('
                COUNT(*) as orders,
                COALESCE(SUM(total), 0) as revenue,
                COALESCE(AVG(total), 0) as average,
                COALESCE(SUM(discount), 0) as discounts,
                COALESCE(SUM(tax), 0) as tax
            ')->first();
        };

        // 1. Sales summary.
        $summary = $getSalesSummary($paidOrders());

        // 2. Previous-period comparison.
        $previousSummary = $getSalesSummary($previousPaidOrders());

        $revenueChange = (float) $previousSummary->revenue > 0
            ? (($summary->revenue - $previousSummary->revenue)
                / $previousSummary->revenue) * 100
            : null;

        $ordersChange = (int) $previousSummary->orders > 0
            ? (($summary->orders - $previousSummary->orders)
                / $previousSummary->orders) * 100
            : null;

        // 3. Units sold.
        $unitsSold = (int) DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'paid')
            ->whereBetween('orders.created_at', [$from, $to])
            ->sum('order_items.quantity');

        // 4. Top-selling products.
        $byProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'paid')
            ->whereBetween('orders.created_at', [$from, $to])
            ->groupBy('order_items.product_name')
            ->selectRaw('
                order_items.product_name as name,
                SUM(order_items.quantity) as qty,
                SUM(order_items.line_total) as revenue
            ')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        // 5. Cashier performance.
        $byCashier = DB::table('orders')
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->where('orders.status', 'paid')
            ->whereBetween('orders.created_at', [$from, $to])
            ->groupBy('users.id', 'users.name')
            ->selectRaw('
                users.name,
                COUNT(orders.id) as orders,
                SUM(orders.total) as revenue
            ')
            ->orderByDesc('revenue')
            ->get();

        // 6. Successful payments by method.
        $byPayment = DB::table('payments')
            ->where('status', 'success')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('method')
            ->selectRaw('
                method,
                COUNT(*) as payments,
                SUM(amount) as total
            ')
            ->orderByDesc('total')
            ->get();

        // 7. Payment status analysis.
        $paymentStatuses = DB::table('payments')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('status')
            ->selectRaw('
                status,
                COUNT(*) as payments,
                COALESCE(SUM(amount), 0) as total
            ')
            ->orderByDesc('payments')
            ->get();

        // 8. Order status analysis.
        $ordersByStatus = DB::table('orders')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('status')
            ->selectRaw('
                status,
                COUNT(*) as orders,
                COALESCE(SUM(total), 0) as total
            ')
            ->orderByDesc('orders')
            ->get();

        // 9. Daily sales data.
        $dailyRows = DB::table('orders')
            ->where('status', 'paid')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('
                DATE(created_at) as report_date,
                COUNT(*) as orders,
                COALESCE(SUM(total), 0) as revenue
            ')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('report_date')
            ->get()
            ->keyBy('report_date');

        $salesTrend = [
            'labels' => [],
            'revenue' => [],
            'orders' => [],
        ];

        $period = CarbonPeriod::create(
            $from->copy()->startOfDay(),
            '1 day',
            $to->copy()->startOfDay()
        );

        foreach ($period as $date) {
            $key = $date->toDateString();
            $daily = $dailyRows->get($key);

            $salesTrend['labels'][] = $date->format('d M');
            $salesTrend['revenue'][] = (float) ($daily->revenue ?? 0);
            $salesTrend['orders'][] = (int) ($daily->orders ?? 0);
        }

        // 10. Chart data.
        $productChart = [
            'labels' => $byProduct->take(8)->pluck('name')->values(),
            'values' => $byProduct->take(8)
                ->pluck('qty')
                ->map(fn ($value) => (float) $value)
                ->values(),
        ];

        $cashierChart = [
            'labels' => $byCashier->pluck('name')->values(),
            'values' => $byCashier->pluck('revenue')
                ->map(fn ($value) => (float) $value)
                ->values(),
        ];

        $paymentChart = [
            'labels' => $byPayment->pluck('method')
                ->map(fn ($method) => ucfirst(str_replace('_', ' ', $method)))
                ->values(),
            'values' => $byPayment->pluck('total')
                ->map(fn ($value) => (float) $value)
                ->values(),
        ];

        // 11. Estimated product profitability.
        // Uses current products.cost, not a historical cost snapshot.
        $productProfitability = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', 'paid')
            ->whereBetween('orders.created_at', [$from, $to])
            ->groupBy('order_items.product_name')
            ->selectRaw('
                order_items.product_name as name,
                SUM(order_items.quantity) as qty,
                SUM(order_items.line_total) as revenue,
                SUM(order_items.quantity * COALESCE(products.cost, 0)) as estimated_cost,
                SUM(
                    order_items.line_total -
                    (order_items.quantity * COALESCE(products.cost, 0))
                ) as estimated_profit
            ')
            ->orderByDesc('estimated_profit')
            ->limit(10)
            ->get();

        $estimatedGrossProfit = (float) DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', 'paid')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('
                COALESCE(SUM(
                    order_items.line_total -
                    (order_items.quantity * COALESCE(products.cost, 0))
                ), 0) as profit
            ')
            ->value('profit');

        $estimatedProfitMargin = (float) $summary->revenue > 0
            ? ($estimatedGrossProfit / $summary->revenue) * 100
            : 0;

        // 12. Customer analytics.
        $totalCustomers = (int) DB::table('customers')->count();

        $newCustomers = (int) DB::table('customers')
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $customerOrderStats = DB::table('orders')
            ->where('status', 'paid')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('customer_id')
            ->select('customer_id')
            ->selectRaw('COUNT(*) as orders')
            ->selectRaw('SUM(total) as spending')
            ->groupBy('customer_id')
            ->get();

        $customersWithOrders = $customerOrderStats->count();

        $returningCustomers = $customerOrderStats
            ->where('orders', '>=', 2)
            ->count();

        $topCustomers = DB::table('orders')
            ->join('customers', 'customers.id', '=', 'orders.customer_id')
            ->where('orders.status', 'paid')
            ->whereBetween('orders.created_at', [$from, $to])
            ->groupBy('customers.id', 'customers.name', 'customers.phone')
            ->selectRaw('
                customers.name,
                customers.phone,
                COUNT(orders.id) as orders,
                SUM(orders.total) as spending
            ')
            ->orderByDesc('spending')
            ->limit(10)
            ->get();

        $customerAverageSpend = $customersWithOrders > 0
            ? (float) $customerOrderStats->sum('spending') / $customersWithOrders
            : 0;

        // 13. Purchasing and supplier analytics.
        $purchasesQuery = DB::table('purchases')
            ->whereBetween(
                DB::raw('COALESCE(purchase_date, purchased_at)'),
                [$from, $to]
            );

        $purchaseSummary = (clone $purchasesQuery)
            ->selectRaw('
                COUNT(*) as purchases,
                COALESCE(SUM(total), 0) as total
            ')
            ->first();

        $purchasesBySupplier = DB::table('purchases')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
            ->whereBetween(
                DB::raw('COALESCE(purchases.purchase_date, purchases.purchased_at)'),
                [$from, $to]
            )
            ->groupBy('purchases.supplier_id', 'suppliers.name')
            ->selectRaw("
                COALESCE(suppliers.name, 'Unknown supplier') as supplier,
                COUNT(purchases.id) as purchases,
                SUM(purchases.total) as total
            ")
            ->orderByDesc('total')
            ->get();

        // 14. Inventory valuation.
        $inventorySummary = DB::table('products')
            ->selectRaw('
                COUNT(*) as products,
                COALESCE(SUM(stock), 0) as units_in_stock,
                COALESCE(SUM(stock * cost), 0) as stock_value,
                COALESCE(SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END), 0) as out_of_stock
            ')
            ->first();

        $lowStock = Product::whereColumn('stock', '<=', 'reorder_level')
            ->orderBy('stock')
            ->limit(20)
            ->get();

        $lowStockCount = (int) Product::whereColumn(
            'stock',
            '<=',
            'reorder_level'
        )->count();

        $outOfStockProducts = Product::where('stock', '<=', 0)
            ->orderBy('name')
            ->limit(20)
            ->get();

        // 15. Products with no sales in the selected period.
        $productSalesQuery = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'paid')
            ->whereBetween('orders.created_at', [$from, $to])
            ->groupBy('order_items.product_id')
            ->selectRaw('
                order_items.product_id,
                SUM(order_items.quantity) as qty_sold,
                SUM(order_items.line_total) as revenue
            ');

        $noSalesProducts = DB::table('products')
            ->leftJoinSub($productSalesQuery, 'period_sales', function ($join) {
                $join->on('products.id', '=', 'period_sales.product_id');
            })
            ->whereNull('period_sales.product_id')
            ->select(
                'products.id',
                'products.name',
                'products.stock',
                'products.price',
                'products.cost'
            )
            ->orderByDesc('products.stock')
            ->limit(10)
            ->get();

        // 16. Stock adjustment analysis.
        $stockAdjustmentSummary = DB::table('stock_adjustments')
    ->whereBetween('created_at', [$from, $to])
    ->selectRaw('
        COUNT(*) as adjustments,
        COALESCE(SUM(`change`), 0) as net_change,
        COALESCE(SUM(CASE WHEN `change` > 0 THEN `change` ELSE 0 END), 0) as added,
        COALESCE(SUM(CASE WHEN `change` < 0 THEN ABS(`change`) ELSE 0 END), 0) as removed
    ')
    ->first();

        $stockAdjustments = DB::table('stock_adjustments')
            ->leftJoin('products', 'products.id', '=', 'stock_adjustments.product_id')
            ->leftJoin('users', 'users.id', '=', 'stock_adjustments.user_id')
            ->whereBetween('stock_adjustments.created_at', [$from, $to])
            ->select(
                DB::raw('`stock_adjustments`.`change` as `change`'),
                'stock_adjustments.stock_before',
                'stock_adjustments.stock_after',
                'stock_adjustments.reason',
                'stock_adjustments.note',
                'stock_adjustments.created_at',
                'products.name as product_name',
                'users.name as user_name'
            )
            ->orderByDesc('stock_adjustments.created_at')
            ->limit(30)
            ->get();

        // 17. Business insights.
        $insights = [
            'top_product' => $byProduct->first(),
            'top_cashier' => $byCashier->first(),
            'top_payment' => $byPayment->first(),
            'payment_total' => (float) $byPayment->sum('total'),
            'product_revenue' => (float) $byProduct->sum('revenue'),
            'cashier_revenue' => (float) $byCashier->sum('revenue'),
        ];

        // 18. Currency.
        $currency = 'KES';

        return view('reports.index', compact(
            'from',
            'to',
            'previousFrom',
            'previousTo',
            'summary',
            'previousSummary',
            'revenueChange',
            'ordersChange',
            'unitsSold',
            'byProduct',
            'byCashier',
            'byPayment',
            'paymentStatuses',
            'ordersByStatus',
            'lowStock',
            'lowStockCount',
            'outOfStockProducts',
            'salesTrend',
            'productChart',
            'cashierChart',
            'paymentChart',
            'insights',
            'productProfitability',
            'estimatedGrossProfit',
            'estimatedProfitMargin',
            'totalCustomers',
            'newCustomers',
            'customersWithOrders',
            'returningCustomers',
            'topCustomers',
            'customerAverageSpend',
            'purchaseSummary',
            'purchasesBySupplier',
            'inventorySummary',
            'noSalesProducts',
            'stockAdjustmentSummary',
            'stockAdjustments',
            'currency'
        ));
    }
}
