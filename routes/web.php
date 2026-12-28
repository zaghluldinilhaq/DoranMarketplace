<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OperationsController as AdminOperationsController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Pembeli / Storefront Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{slug}', [CatalogController::class, 'show'])->name('product.show');

// Info Toko
Route::get('/tentang', [HomeController::class, 'info'])->defaults('page', 'tentang')->name('info.about');
Route::get('/faq', [HomeController::class, 'info'])->defaults('page', 'faq')->name('info.faq');
Route::get('/kontak', [HomeController::class, 'info'])->defaults('page', 'kontak')->name('info.contact');
Route::get('/kebijakan', [HomeController::class, 'info'])->defaults('page', 'kebijakan')->name('info.policy');

// Keranjang & Voucher
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/item/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/item/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/voucher', [CartController::class, 'applyVoucher'])->name('cart.voucher.apply');
Route::delete('/keranjang/voucher', [CartController::class, 'removeVoucher'])->name('cart.voucher.remove');

// Checkout, Pembayaran & Konfirmasi (mendukung tamu & user terdaftar)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/pembayaran/{orderNumber}', [CheckoutController::class, 'payment'])->name('payment.show');
Route::post('/pembayaran/{orderNumber}/simulasi', [CheckoutController::class, 'simulatePayment'])->name('payment.simulate');
Route::post('/webhook/pembayaran', [CheckoutController::class, 'webhook'])->name('payment.webhook');
Route::get('/pesanan/{orderNumber}/konfirmasi', [CheckoutController::class, 'confirmation'])->name('order.confirmation');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Akun Pembeli
Route::middleware('auth')->prefix('akun')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::put('/profil', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::post('/alamat', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::patch('/alamat/{address}/utama', [AccountController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::delete('/alamat/{address}', [AccountController::class, 'deleteAddress'])->name('addresses.destroy');

    Route::get('/pesanan/{orderNumber}', [AccountController::class, 'showOrder'])->name('orders.show');
    Route::post('/pesanan/{orderNumber}/batalkan', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/pesanan/{orderNumber}/selesai', [AccountController::class, 'completeOrder'])->name('orders.complete');
    Route::post('/pesanan/{orderNumber}/ulasan', [AccountController::class, 'storeReview'])->name('orders.review');
    Route::post('/pesanan/{orderNumber}/retur', [AccountController::class, 'storeReturn'])->name('orders.return');

    Route::post('/wishlist/{product}', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

// Panel Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('produk', AdminProductController::class)->names('products')->parameters(['produk' => 'product']);

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/pesanan/{order}/cetak', [AdminOrderController::class, 'printInvoice'])->name('orders.print');

    Route::get('/voucher', [AdminVoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/voucher', [AdminVoucherController::class, 'store'])->name('vouchers.store');
    Route::put('/voucher/{voucher}', [AdminVoucherController::class, 'update'])->name('vouchers.update');
    Route::delete('/voucher/{voucher}', [AdminVoucherController::class, 'destroy'])->name('vouchers.destroy');

    Route::get('/banner', [AdminBannerController::class, 'index'])->name('banners.index');
    Route::post('/banner', [AdminBannerController::class, 'store'])->name('banners.store');
    Route::put('/banner/{banner}', [AdminBannerController::class, 'update'])->name('banners.update');
    Route::patch('/banner/{banner}/toggle', [AdminBannerController::class, 'toggle'])->name('banners.toggle');
    Route::delete('/banner/{banner}', [AdminBannerController::class, 'destroy'])->name('banners.destroy');

    Route::get('/pelanggan', [AdminOperationsController::class, 'customers'])->name('customers.index');
    Route::get('/retur', [AdminOperationsController::class, 'returns'])->name('returns.index');
    Route::patch('/retur/{returnRequest}', [AdminOperationsController::class, 'updateReturn'])->name('returns.update');
    Route::get('/laporan', [AdminOperationsController::class, 'reports'])->name('reports.index');
    Route::get('/laporan/ekspor', [AdminOperationsController::class, 'exportReportsCsv'])->name('reports.export');
    Route::get('/pengaturan', [AdminOperationsController::class, 'settings'])->name('settings.index');
    Route::put('/pengaturan', [AdminOperationsController::class, 'updateSettings'])->name('settings.update');
});
