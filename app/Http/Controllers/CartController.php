<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function index(): View
    {
        $cart = $this->cartService->getCartWithItems();
        $voucherCode = session('applied_voucher_code');
        $voucher = $voucherCode ? Voucher::where('code', $voucherCode)->first() : null;

        $summary = $this->cartService->summarize($cart, $voucher);
        if ($voucher && ! $summary['voucher']) {
            session()->forget('applied_voucher_code');
        }

        return view('store.cart', [
            'cart' => $cart,
            'summary' => $summary,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
            'action' => ['nullable', 'in:cart,buy_now'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $variant = ! empty($validated['variant_id'])
            ? ProductVariant::where('product_id', $product->id)->find($validated['variant_id'])
            : null;

        $result = $this->cartService->addItem($product, $variant, (int) $validated['qty']);
        if (! $result['ok']) {
            return back()->with('error', $result['message']);
        }

        if (($validated['action'] ?? 'cart') === 'buy_now') {
            return redirect()->route('checkout.index')->with('success', $result['message']);
        }

        return redirect()->route('cart.index')->with('success', $result['message']);
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $cart = $this->cartService->getCartWithItems();
        if (! $cart || $item->cart_id !== $cart->id) {
            abort(403);
        }

        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $result = $this->cartService->updateItemQty($item, (int) $validated['qty']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function remove(CartItem $item): RedirectResponse
    {
        $cart = $this->cartService->getCartWithItems();
        if (! $cart || $item->cart_id !== $cart->id) {
            abort(403);
        }

        $item->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function applyVoucher(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $voucher = Voucher::where('code', $code)->first();
        if (! $voucher) {
            return back()->with('error', 'Kode voucher tidak ditemukan.');
        }

        $cart = $this->cartService->getCartWithItems();
        $summary = $this->cartService->summarize($cart);
        if (! $voucher->isValidForSubtotal($summary['subtotal'])) {
            return back()->with('error', 'Voucher tidak memenuhi syarat minimal belanja, kuota habis, atau sudah kedaluwarsa.');
        }

        session(['applied_voucher_code' => $voucher->code]);

        return back()->with('success', "Voucher {$voucher->code} berhasil diterapkan!");
    }

    public function removeVoucher(): RedirectResponse
    {
        session()->forget('applied_voucher_code');

        return back()->with('success', 'Voucher dihapus dari pesanan.');
    }
}
