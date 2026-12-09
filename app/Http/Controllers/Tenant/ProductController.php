<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProductController extends Controller
{
    /**
     * Display the product catalogue.
     */
    public function index(Request $request)
    {
        $products = Product::with(['category', 'brand'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->where('category_id', $request->category);
            })
            ->when($request->filled('brand'), function ($q) use ($request) {
                $q->where('brand_id', $request->brand);
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('active', $request->status === 'active');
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
            'createRoute' => 'catalogue.products.create',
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
     * Create a product and optionally store its image.
     */
    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        $imagePath = null;

        if ($request->hasFile('image')) {
            try {
                $imagePath = $this->storeProductImage(
                    $request->file('image')
                );

                $data['image_path'] = $imagePath;
            } catch (Throwable $exception) {
                report($exception);

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'The product image could not be saved. Please try again.',
                    ]);
            }
        }

        try {
            Product::create($data);
        } catch (Throwable $exception) {
            if ($imagePath) {
                $this->deleteImageIfUnused($imagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'product' => 'The product could not be created. Please try again.',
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
     * Update a product and optionally replace its image.
     */
    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);

        $oldImagePath = $product->image_path;
        $newImagePath = null;

        if ($request->hasFile('image')) {
            try {
                $newImagePath = $this->storeProductImage(
                    $request->file('image')
                );

                $data['image_path'] = $newImagePath;
            } catch (Throwable $exception) {
                report($exception);

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'The new image could not be saved. Your existing image has been kept.',
                    ]);
            }
        }

        try {
            $product->update($data);
        } catch (Throwable $exception) {
            if ($newImagePath) {
                $this->deleteImageIfUnused($newImagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'product' => 'The product could not be updated. Please try again.',
                ]);
        }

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
                'This product is linked to sales and cannot be deleted.'
            );
        }

        $imagePath = $product->image_path;

        try {
            $product->delete();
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

        return back()->with('success', 'Product deleted successfully.');
    }

    /**
     * Store an uploaded product image on the current tenant's public disk.
     *
     * Database path format:
     * products/unique-filename.jpg
     */
    private function storeProductImage(UploadedFile $file): string
    {
        if (!$file->isValid()) {
            throw new \RuntimeException('The uploaded image is invalid.');
        }

        $disk = Storage::disk('public');

        $directory = 'products';

        if (!$disk->exists($directory)) {
            $disk->makeDirectory($directory);
        }

        $extension = strtolower(
            $file->guessExtension() ?: $file->getClientOriginalExtension()
        );

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new \RuntimeException('Unsupported image format.');
        }

        $filename = Str::uuid()->toString() . '.' . $extension;

        $path = $file->storeAs(
            $directory,
            $filename,
            'public'
        );

        if (!$path || !$disk->exists($path)) {
            throw new \RuntimeException('The image could not be written to tenant storage.');
        }

        $mimeType = $disk->mimeType($path);

        if (!$mimeType || !str_starts_with($mimeType, 'image/')) {
            $disk->delete($path);

            throw new \RuntimeException('The saved file is not a valid image.');
        }

        return $path;
    }

    /**
     * Delete an image only when no other product uses it.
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
                Rule::unique('products', 'sku')->ignore($product?->id),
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
                Rule::in(['goods', 'service']),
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

        unset($data['image']);

        $data['cost'] = $data['cost'] ?? 0;
        $data['stock'] = $data['stock'] ?? 0;

        $data['track_stock'] = $request->boolean('track_stock');
        $data['is_taxable'] = $request->boolean('is_taxable');
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
