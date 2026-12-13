<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Support\BranchContext;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ProductController extends Controller
{
    /**
     * Display the product catalogue.
     *
     * Product information is company-wide.
     * Displayed stock comes from branch_stocks.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        /*
        |--------------------------------------------------------------------------
        | Global branch context
        |--------------------------------------------------------------------------
        */

        $branchContext = app(BranchContext::class);

$isAllBranches = $branchContext->isAll();
$selectedBranch = $branchContext->branch();
$selectedBranchId = $branchContext->id();

        /*
        |--------------------------------------------------------------------------
        | Check branch stock table
        |--------------------------------------------------------------------------
        */

        $hasBranchStockTable =
            Schema::hasTable('branch_stocks')
            && Schema::hasColumn('branch_stocks', 'branch_id')
            && Schema::hasColumn('branch_stocks', 'product_id')
            && Schema::hasColumn('branch_stocks', 'quantity');

        /*
        |--------------------------------------------------------------------------
        | Product query
        |--------------------------------------------------------------------------
        */

        $query = Product::query()
            ->with(['category', 'brand']);

        /*
         * Attach branch_stock as a calculated attribute.
         *
         * Selected branch:
         *     Sum quantity for that branch only.
         *
         * All branches:
         *     Sum quantity across all branches.
         *
         * No selected branch:
         *     Do not display company-wide products.stock as branch stock.
         */

        if ($hasBranchStockTable) {

            $branchStockQuery = DB::table('branch_stocks')
                ->selectRaw('COALESCE(SUM(branch_stocks.quantity), 0)')
                ->whereColumn(
                    'branch_stocks.product_id',
                    'products.id'
                );

            if (!$isAllBranches) {

                if ($selectedBranchId !== null) {

                    $branchStockQuery->where(
                        'branch_stocks.branch_id',
                        $selectedBranchId
                    );

                } else {

                    // Fail closed when there is no selected branch.
                    $branchStockQuery->whereRaw('1 = 0');
                }
            }

            $query->addSelect([
                'branch_stock' => $branchStockQuery,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Search and filters
        |--------------------------------------------------------------------------
        */

        $products = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where(
                    'category_id',
                    $request->input('category')
                );
            })
            ->when($request->filled('brand'), function ($query) use ($request) {
                $query->where(
                    'brand_id',
                    $request->input('brand')
                );
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if ($request->input('status') === 'active') {
                    $query->where('active', true);
                } elseif ($request->input('status') === 'inactive') {
                    $query->where('active', false);
                }
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('tenant.catalogue.index', [
            'type' => 'products',
            'title' => 'Products',
            'description' => 'Manage your products, prices and stock levels.',

            'items' => $products,

            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),

            'total' => Product::count(),
            'activeCount' => Product::where('active', true)->count(),
            'inactiveCount' => Product::where('active', false)->count(),

            'createRoute' => 'catalogue.products.create',

            // Global branch selection.
            'selectedBranch' => $selectedBranch,
            'selectedBranchId' => $selectedBranchId,
            'isAllBranches' => $isAllBranches,

            // Helps the view distinguish missing stock configuration.
            'hasBranchStockTable' => $hasBranchStockTable,
        ]);
    }

    /**
     * Show the product creation form.
     */
    public function create()
    {
        return view('tenant.catalogue.form', [
            'type' => 'products',
            'title' => 'Add product',
            'item' => new Product(),

            'categories' => Category::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'brands' => Brand::where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Store a new product.
     */
    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        $imagePath = null;

        try {

            if ($request->hasFile('image')) {

                $imagePath = $this->storeProductImage(
                    $request->file('image')
                );

                $data['image_path'] = $imagePath;
            }

            DB::transaction(function () use ($data) {
                Product::create($data);
            });

        } catch (Throwable $exception) {

            if ($imagePath) {
                $this->deleteImageIfUnused($imagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'product' => 'The product could not be created. Please check the details and try again.',
                ]);
        }

        return redirect()
            ->route('catalogue.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show the product editing form.
     */
    public function edit(Product $product)
    {
        return view('tenant.catalogue.form', [
            'type' => 'products',
            'title' => 'Edit product',
            'item' => $product,

            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);

        $oldImagePath = $product->image_path;
        $newImagePath = null;

        try {

            if ($request->hasFile('image')) {

                $newImagePath = $this->storeProductImage(
                    $request->file('image')
                );

                $data['image_path'] = $newImagePath;
            }

            DB::transaction(function () use ($product, $data) {
                $product->update($data);
            });

        } catch (Throwable $exception) {

            if ($newImagePath) {
                $this->deleteImageIfUnused($newImagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'product' => 'The product could not be updated. Your existing product details and image have been preserved.',
                ]);
        }

        // Remove the old image only after a successful update.
        if (
            $newImagePath &&
            $oldImagePath &&
            $oldImagePath !== $newImagePath
        ) {
            $this->deleteImageIfUnused($oldImagePath);
        }

        return redirect()
            ->route('catalogue.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete a product.
     *
     * Products linked to historical sales are protected.
     */
    public function destroy(Product $product)
    {
        if (
            Schema::hasTable('order_items') &&
            DB::table('order_items')
                ->where('product_id', $product->id)
                ->exists()
        ) {
            return back()->with(
                'error',
                'This product is linked to sales and cannot be deleted. You can deactivate it instead.'
            );
        }

        $imagePath = $product->image_path;

        try {

            DB::transaction(function () use ($product) {
                $product->delete();
            });

        } catch (Throwable $exception) {

            report($exception);

            return back()->with(
                'error',
                'The product could not be deleted. Please try again.'
            );
        }

        if ($imagePath) {
            $this->deleteImageIfUnused($imagePath);
        }

        return back()->with(
            'success',
            'Product deleted successfully.'
        );
    }

    /**
     * Store an uploaded product image on the current tenant's public disk.
     *
     * Database path example:
     * products/unique-filename.jpg
     */
    private function storeProductImage(UploadedFile $file): string
    {
        if (!$file->isValid()) {
            throw new RuntimeException('The uploaded image is invalid.');
        }

        $disk = Storage::disk('public');

        $directory = 'products';

        if (!$disk->exists($directory)) {
            $disk->makeDirectory($directory);
        }

        $extension = strtolower(
            $file->guessExtension() ?: $file->getClientOriginalExtension()
        );

        $allowedExtensions = [
            'jpg',
            'jpeg',
            'png',
            'webp',
        ];

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new RuntimeException('Unsupported image format.');
        }

        $filename = Str::uuid()->toString() . '.' . $extension;

        $path = $file->storeAs(
            $directory,
            $filename,
            'public'
        );

        if (!$path || !$disk->exists($path)) {
            throw new RuntimeException(
                'The image could not be saved to tenant storage.'
            );
        }

        $mimeType = $disk->mimeType($path);

        $allowedMimeTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (!in_array($mimeType, $allowedMimeTypes, true)) {

            $disk->delete($path);

            throw new RuntimeException(
                'The saved file is not a supported image.'
            );
        }

        return $path;
    }

    /**
     * Delete an image only when no product is using it.
     */
    private function deleteImageIfUnused(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        try {

            $stillInUse = Product::where('image_path', $imagePath)
                ->exists();

            if (!$stillInUse) {
                Storage::disk('public')->delete($imagePath);
            }

        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Validate and prepare product data.
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'brand_id' => [
                'nullable',
                'integer',
                'exists:brands,id',
            ],

            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')
                    ->ignore($product?->id),
            ],

            'barcode' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'cost' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'wholesale_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'stock' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'reorder_level' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'unit' => [
                'required',
                'string',
                'max:40',
            ],

            'product_type' => [
                'required',
                Rule::in([
                    'goods',
                    'service',
                ]),
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'track_stock' => [
                'nullable',
                'boolean',
            ],

            'is_taxable' => [
                'nullable',
                'boolean',
            ],

            'tax_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'active' => [
                'nullable',
                'boolean',
            ],
        ]);

        // The uploaded file is stored separately.
        unset($data['image']);

        /*
         * Preserve existing legacy stock if the form does not submit it.
         * This does not update branch_stocks.
         */
        $data['cost'] = $data['cost'] ?? 0;
        $data['wholesale_price'] = $data['wholesale_price'] ?? 0;

        $data['stock'] = $data['stock']
            ?? ($product?->stock ?? 0);

        $data['reorder_level'] = $data['reorder_level'] ?? 0;
        $data['tax_rate'] = $data['tax_rate'] ?? 0;

        // Normalize checkbox values.
        $data['track_stock'] = $request->boolean('track_stock');
        $data['is_taxable'] = $request->boolean('is_taxable');
        $data['active'] = $request->boolean('active');

        // Services should not be tracked as physical stock.
        if (($data['product_type'] ?? null) === 'service') {
            $data['track_stock'] = false;
            $data['stock'] = 0;
        }

        return $data;
    }
}
