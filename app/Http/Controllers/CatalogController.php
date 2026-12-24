<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::with('children')
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->whereNull('parent_id')
            ->orderBy('id')
            ->get();

        $query = Product::with(['images', 'variants', 'category'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum('orderItems', 'qty')
            ->where('is_active', true);

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $selectedCategories = array_filter((array) $request->input('kategori', []));
        if (is_string($request->input('kategori')) && $request->input('kategori') !== '') {
            $selectedCategories = [$request->input('kategori')];
        }

        if (! empty($selectedCategories)) {
            $categoryIds = Category::whereIn('slug', $selectedCategories)
                ->orWhereIn('id', array_filter($selectedCategories, 'is_numeric'))
                ->pluck('id');

            $childIds = Category::whereIn('parent_id', $categoryIds)->pluck('id');
            $allCatIds = $categoryIds->merge($childIds)->unique();

            if ($allCatIds->isNotEmpty()) {
                $query->whereIn('category_id', $allCatIds);
            }
        }

        if ($request->boolean('promo')) {
            $query->whereNotNull('discount_price')
                ->whereColumn('discount_price', '<', 'price');
        }

        $minPrice = (int) preg_replace('/\D/', '', (string) $request->input('harga_min', ''));
        $maxPrice = (int) preg_replace('/\D/', '', (string) $request->input('harga_max', ''));

        if ($minPrice > 0) {
            $query->whereRaw('COALESCE(discount_price, price) >= ?', [$minPrice]);
        }
        if ($maxPrice > 0) {
            $query->whereRaw('COALESCE(discount_price, price) <= ?', [$maxPrice]);
        }

        if ($request->filled('rating')) {
            $minRating = (float) $request->input('rating');
            $query->whereRaw(
                '(SELECT AVG(reviews.rating) FROM reviews WHERE reviews.product_id = products.id) >= ?',
                [$minRating]
            );
        }

        if ($format = trim((string) $request->input('format', ''))) {
            $query->whereHas('variants', fn ($v) => $v->where('name', 'like', "%{$format}%"));
        }

        $sort = $request->input('sort', 'terlaris');
        match ($sort) {
            'terbaru' => $query->latest('id'),
            'termurah' => $query->orderByRaw('COALESCE(discount_price, price) ASC'),
            'termahal' => $query->orderByRaw('COALESCE(discount_price, price) DESC'),
            default => $query->orderByDesc('is_featured')->orderByDesc('order_items_sum_qty'),
        };

        $products = $query->paginate(9)->withQueryString();

        return view('store.catalog', compact(
            'categories',
            'products',
            'selectedCategories',
            'sort',
            'minPrice',
            'maxPrice'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::with(['category.parent', 'images', 'variants', 'reviews.user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with(['images', 'variants'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id);
            })
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $fallback = Product::with(['images', 'variants'])
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->where('is_active', true)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->take(4 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->merge($fallback);
        }

        $isWishlisted = Auth::check() && Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        return view('store.product-detail', compact('product', 'relatedProducts', 'isWishlisted'));
    }
}
