<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images', 'variants'])->latest('id');

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->paginate(12)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'weight_gram' => 250]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        DB::transaction(function () use ($request, $validated) {
            $slug = Str::slug($validated['name']);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(4));
            }

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'discount_price' => ($validated['discount_price'] ?? null) ?: null,
                'weight_gram' => $validated['weight_gram'],
                'is_active' => $request->boolean('is_active'),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            $this->syncImages($request, $product);
            $this->syncVariants($validated['variants'], $product);
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants']);
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        DB::transaction(function () use ($request, $validated, $product) {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'discount_price' => ($validated['discount_price'] ?? null) ?: null,
                'weight_gram' => $validated['weight_gram'],
                'is_active' => $request->boolean('is_active'),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            $this->syncImages($request, $product);
            $this->syncVariants($validated['variants'], $product);
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ($product->images as $img) {
            $this->deleteStoredImageFile($img->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'discount_price' => ['nullable', 'integer', 'min:0'],
            'weight_gram' => ['required', 'integer', 'min:0'],
            'image_urls' => ['nullable', 'string'],
            'images.*' => ['nullable', 'image', 'max:3072'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.name' => ['required', 'string', 'max:100'],
            'variants.*.sku' => ['required', 'string', 'max:100'],
            'variants.*.price' => ['required', 'integer', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
        ]);
    }

    private function syncImages(Request $request, Product $product): void
    {
        $deleteIds = $request->input('delete_images', []);
        if (is_array($deleteIds) && ! empty($deleteIds)) {
            $toDelete = $product->images()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $img) {
                $this->deleteStoredImageFile($img->image_path);
                $img->delete();
            }
        }

        $sort = $product->images()->max('sort_order') ?? 0;
        $hasPrimary = $product->images()->where('is_primary', true)->exists();

        if (! $hasPrimary && ($firstRemaining = $product->images()->orderBy('sort_order')->first())) {
            $firstRemaining->update(['is_primary' => true]);
            $hasPrimary = true;
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = ImageStorage::storeUploaded($file, 'products');
                $sort++;
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => ! $hasPrimary,
                    'sort_order' => $sort,
                ]);
                $hasPrimary = true;
            }
        }

        if ($urls = trim((string) $request->input('image_urls', ''))) {
            foreach (preg_split('/\r\n|\r|\n/', $urls) as $url) {
                $url = trim($url);
                if ($url === '') {
                    continue;
                }
                $sort++;
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $url,
                    'is_primary' => ! $hasPrimary,
                    'sort_order' => $sort,
                ]);
                $hasPrimary = true;
            }
        }
    }

    private function syncVariants(array $variantsData, Product $product): void
    {
        $keepIds = [];

        foreach ($variantsData as $v) {
            if (! empty($v['id'])) {
                $variant = ProductVariant::where('product_id', $product->id)->find($v['id']);
                if ($variant) {
                    $variant->update([
                        'name' => $v['name'],
                        'sku' => $v['sku'],
                        'price' => $v['price'],
                        'stock' => $v['stock'],
                    ]);
                    $keepIds[] = $variant->id;
                    continue;
                }
            }

            $created = ProductVariant::create([
                'product_id' => $product->id,
                'name' => $v['name'],
                'sku' => $v['sku'],
                'price' => $v['price'],
                'stock' => $v['stock'],
            ]);
            $keepIds[] = $created->id;
        }

        $product->variants()->whereNotIn('id', $keepIds)->delete();
    }

    private function deleteStoredImageFile(?string $path): void
    {
        ImageStorage::deleteIfLocal($path);
    }
}
