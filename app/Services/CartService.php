<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function guestSessionKey(): string
    {
        $key = session('guest_cart_session_id');
        if (! is_string($key) || $key === '') {
            $key = session()->getId();
            session(['guest_cart_session_id' => $key]);
        }

        return $key;
    }

    public function getOrCreateCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        return Cart::firstOrCreate(['session_id' => $this->guestSessionKey()]);
    }

    public function getCartWithItems(): ?Cart
    {
        $query = Cart::with(['items.product.images', 'items.variant']);

        if (Auth::check()) {
            return $query->where('user_id', Auth::id())->first();
        }

        $sessionKey = session('guest_cart_session_id') ?: session()->getId();

        return $query->where('session_id', $sessionKey)->first();
    }

    public function mergeSessionCartToUser(string $previousSessionId, int $userId): void
    {
        $sessionCart = Cart::with('items')->where('session_id', $previousSessionId)->first();
        if (! $sessionCart || $sessionCart->items->isEmpty()) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $userId]);

        foreach ($sessionCart->items as $item) {
            $existing = $userCart->items()
                ->where('product_id', $item->product_id)
                ->where('variant_id', $item->variant_id)
                ->first();

            if ($existing) {
                $existing->increment('qty', $item->qty);
            } else {
                $userCart->items()->create([
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'qty' => $item->qty,
                ]);
            }
        }

        $sessionCart->delete();
    }

    public function addItem(Product $product, ?ProductVariant $variant, int $qty): array
    {
        if (! $product->is_active) {
            return ['ok' => false, 'message' => 'Produk sedang tidak tersedia.'];
        }

        $variant ??= $product->variants()->orderBy('id')->first();
        if (! $variant) {
            return ['ok' => false, 'message' => 'Varian produk tidak ditemukan.'];
        }

        if ($variant->stock < $qty) {
            return ['ok' => false, 'message' => 'Stok tidak mencukupi. Tersisa '.$variant->stock.' unit.'];
        }

        $cart = $this->getOrCreateCart();
        $item = $cart->items()
            ->where('product_id', $product->id)
            ->where('variant_id', $variant->id)
            ->first();

        $newQty = ($item?->qty ?? 0) + $qty;
        if ($newQty > $variant->stock) {
            return ['ok' => false, 'message' => 'Jumlah di keranjang melebihi stok tersedia ('.$variant->stock.' unit).'];
        }

        if ($item) {
            $item->update(['qty' => $newQty]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'qty' => $qty,
            ]);
        }

        return ['ok' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang.'];
    }

    public function updateItemQty(CartItem $item, int $qty): array
    {
        if ($qty <= 0) {
            $item->delete();

            return ['ok' => true, 'message' => 'Produk dihapus dari keranjang.'];
        }

        $maxStock = $item->variant?->stock ?? 0;
        if ($qty > $maxStock) {
            return ['ok' => false, 'message' => 'Stok maksimal untuk varian ini adalah '.$maxStock.' unit.'];
        }

        $item->update(['qty' => $qty]);

        return ['ok' => true, 'message' => 'Jumlah produk diperbarui.'];
    }

    public function summarize(?Cart $cart, ?Voucher $voucher = null): array
    {
        $items = $cart?->items ?? collect();
        $subtotal = 0;
        $totalWeightGram = 0;

        foreach ($items as $item) {
            $subtotal += $item->line_total;
            $totalWeightGram += ($item->product?->weight_gram ?? 0) * $item->qty;
        }

        $discount = $voucher ? $voucher->calculateDiscount($subtotal) : 0;

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'total_weight_gram' => $totalWeightGram,
            'discount' => $discount,
            'voucher' => $discount > 0 ? $voucher : null,
        ];
    }
}
