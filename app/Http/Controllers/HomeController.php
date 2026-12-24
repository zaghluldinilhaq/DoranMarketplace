<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $categories = Category::whereNull('parent_id')->orderBy('id')->take(5)->get();

        $bestSellers = Product::with(['images', 'variants'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum('orderItems', 'qty')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('order_items_sum_qty')
            ->take(4)
            ->get();

        $latestProducts = Product::with(['images', 'variants'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_active', true)
            ->latest('id')
            ->take(4)
            ->get();

        return view('store.home', compact('banners', 'categories', 'bestSellers', 'latestProducts'));
    }

    public function info(string $page = 'faq'): View
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('store.info', compact('page', 'settings'));
    }
}
