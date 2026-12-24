<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('layouts.*', function ($view): void {
            $cartCount = 0;
            $navCategories = collect();
            $storeSettings = [
                'store_name' => 'DoranMarketplace',
                'store_tagline' => 'Toko game digital, kaset konsol original, dan perlengkapan gaming terpercaya di Indonesia.',
                'store_address' => 'Jl. Senopati No. 88, Jakarta Selatan',
                'whatsapp' => '+62 812-3456-7890',
                'email' => 'support@doranmarketplace.id',
            ];

            try {
                if (Schema::hasTable('categories')) {
                    $navCategories = Category::whereNull('parent_id')
                        ->orderBy('id')
                        ->take(5)
                        ->get();
                }

                if (Schema::hasTable('settings')) {
                    $dbSettings = Setting::pluck('value', 'key')->toArray();
                    $storeSettings = array_merge($storeSettings, $dbSettings);
                }

                if (Schema::hasTable('carts') && Schema::hasTable('cart_items')) {
                    $cart = Auth::check()
                        ? Cart::where('user_id', Auth::id())->first()
                        : Cart::where('session_id', session()->getId())->first();

                    if ($cart) {
                        $cartCount = (int) $cart->items()->sum('qty');
                    }
                }
            } catch (\Throwable) {
                // Abaikan saat migrasi awal belum dijalankan
            }

            $view->with([
                'headerCartCount' => $cartCount,
                'headerNavCategories' => $navCategories,
                'storeSettings' => $storeSettings,
            ]);
        });
    }
}
