<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\ReturnRequest;
use App\Models\Review;
use App\Models\Wishlist;
use App\Services\NotificationService;
use App\Services\OrderService;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class AccountController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly NotificationService $notificationService,
    ) {}

    public function index(): View
    {
        $user = Auth::user();
        $orders = $user->orders()->with(['items', 'payment', 'shipment'])->latest()->get();
        $addresses = $user->addresses()->orderByDesc('is_default')->get();
        $wishlists = $user->wishlists()->with('product.images', 'product.variants')->get();
        $notifications = $user->notificationsLog()->latest()->take(15)->get();

        return view('store.account', compact('user', 'orders', 'addresses', 'wishlists', 'notifications'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'penerima' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kode_pos' => ['required', 'string', 'max:15'],
            'alamat_lengkap' => ['required', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $isDefault = (bool) ($validated['is_default'] ?? false) || $user->addresses()->count() === 0;
        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create(array_merge($validated, ['is_default' => $isDefault]));

        return back()->with('success', 'Alamat pengiriman ditambahkan.');
    }

    public function setDefaultAddress(Address $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Alamat utama diperbarui.');
    }

    public function deleteAddress(Address $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();

        return back()->with('success', 'Alamat dihapus.');
    }

    public function showOrder(string $orderNumber): View
    {
        $order = Order::with(['items.product', 'payment', 'shipment', 'returnRequest'])
            ->where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $reviewedProductIds = Review::where('user_id', Auth::id())
            ->where('order_id', $order->id)
            ->pluck('product_id')
            ->toArray();

        return view('store.order-detail', compact('order', 'reviewedProductIds'));
    }

    public function cancelOrder(string $orderNumber): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        try {
            $this->orderService->cancelOrder($order);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan dibatalkan dan stok produk dikembalikan.');
    }

    public function completeOrder(string $orderNumber): RedirectResponse
    {
        $order = Order::with('shipment')
            ->where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== Order::STATUS_DIKIRIM) {
            return back()->with('error', 'Hanya pesanan berstatus Dikirim yang dapat diselesaikan.');
        }

        $order->update(['status' => Order::STATUS_SELESAI]);
        if ($order->shipment) {
            $order->shipment->update(['status' => 'terkirim']);
        }

        $this->notificationService->notifyOrderEvent(
            $order,
            "Pesanan {$order->order_number} Selesai",
            'Terima kasih telah berbelanja di DoranMarketplace! Anda kini dapat memberikan ulasan produk.'
        );

        return back()->with('success', 'Pesanan ditandai selesai. Anda dapat memberikan ulasan produk.');
    }

    public function storeReview(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->where('status', Order::STATUS_SELESAI)
            ->firstOrFail();

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $purchased = $order->items()->where('product_id', $validated['product_id'])->exists();
        if (! $purchased) {
            return back()->with('error', 'Produk tidak ada dalam pesanan ini.');
        }

        $photoPath = $request->hasFile('photo')
            ? ImageStorage::storeUploaded($request->file('photo'), 'reviews')
            : null;

        Review::updateOrCreate(
            [
                'product_id' => $validated['product_id'],
                'user_id' => Auth::id(),
                'order_id' => $order->id,
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
                'photo_path' => $photoPath,
            ]
        );

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }

    public function storeReturn(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->where('status', Order::STATUS_SELESAI)
            ->firstOrFail();

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
            'evidence_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $evidencePath = $request->hasFile('evidence_image')
            ? ImageStorage::storeUploaded($request->file('evidence_image'), 'returns')
            : null;

        ReturnRequest::updateOrCreate(
            ['order_id' => $order->id, 'user_id' => Auth::id()],
            [
                'reason' => $validated['reason'],
                'evidence_image' => $evidencePath,
                'status' => 'menunggu',
            ]
        );

        return back()->with('success', 'Pengajuan retur / refund telah dikirim dan menunggu peninjauan admin.');
    }

    public function toggleWishlist(Product $product): RedirectResponse
    {
        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Produk dihapus dari wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produk disimpan ke wishlist.');
    }
}
