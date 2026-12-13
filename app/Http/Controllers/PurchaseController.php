<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Support\BranchContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    /**
     * Display purchases belonging to the selected branch.
     */
    public function index()
    {
        $branches = app(BranchContext::class);

        $query = Purchase::with('supplier')->latest();

        $branches->apply($query, 'branch_id');

        return view('inventory.purchases.index', [
            'purchases' => $query->paginate(20),
        ]);
    }

    /**
     * Show the purchase creation form.
     */
    public function create()
    {
        $supplierQuery = Supplier::query();
        $productQuery = Product::query();

        // Apply active filters only when the columns exist.
        if (Schema::hasColumn('suppliers', 'active')) {
            $supplierQuery->where('active', true);
        }

        if (Schema::hasColumn('products', 'active')) {
            $productQuery->where('active', true);
        }

        return view('inventory.purchases.create', [
            'suppliers' => $supplierQuery->orderBy('name')->get(),
            'products'  => $productQuery->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a purchase and update stock.
     */
    public function store(Request $request)
    {
        $branches = app(BranchContext::class);

        // A purchase must belong to one specific branch.
        // Owner/Admin must select a branch instead of All Branches.
        $branchId = $branches->id();

        if ($branchId === null) {
            throw ValidationException::withMessages([
                'branch_id' => 'Please select a specific branch before recording a purchase.',
            ]);
        }

        $data = $request->validate([
            'supplier_id'        => ['required', 'exists:suppliers,id'],
            'purchase_date'      => ['required', 'date'],
            'notes'              => ['nullable', 'string', 'max:255'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
            'items.*.unit_cost'  => ['required', 'numeric', 'min:0'],
        ]);

        $purchase = DB::transaction(function () use ($data, $branchId) {
            $purchase = Purchase::create([
                'reference'     => 'PO-' . now()->format('ymdHis') . random_int(10, 99),
                'supplier_id'   => $data['supplier_id'],
                'user_id'       => auth()->id(),
                'branch_id'     => $branchId,
                'purchase_date' => $data['purchase_date'],
                'notes'         => $data['notes'] ?? null,
            ]);

            $total = 0;

            foreach ($data['items'] as $row) {
                $line = round(
                    $row['quantity'] * $row['unit_cost'],
                    2
                );

                $purchase->items()->create([
                    'product_id' => $row['product_id'],
                    'quantity'   => $row['quantity'],
                    'unit_cost'  => $row['unit_cost'],
                    'line_total' => $line,
                ]);

                $product = Product::lockForUpdate()
                    ->findOrFail($row['product_id']);

                $product->update([
                    'stock' => $product->stock + $row['quantity'],
                    'cost'  => $row['unit_cost'],
                ]);

                $total += $line;
            }

            $purchase->update([
                'total' => $total,
            ]);

            return $purchase;
        });

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('status', 'Purchase received, stock updated.');
    }

    /**
     * Display a purchase only if it belongs to the selected branch.
     */
    public function show(Purchase $purchase)
    {
        $branches = app(BranchContext::class);

        $query = Purchase::with('supplier', 'items.product')
            ->whereKey($purchase->getKey());

        $branches->apply($query, 'branch_id');

        $purchase = $query->firstOrFail();

        return view('inventory.purchases.show', [
            'purchase' => $purchase,
        ]);
    }
}
