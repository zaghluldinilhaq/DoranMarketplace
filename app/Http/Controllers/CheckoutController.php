<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Voucher;
use App\Services\CartService;
use App\Services\DummyPaymentService;
use App\Services\OrderService;
use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly ShippingService $shippingService,
        private readonly OrderService $orderService,
        private readonly DummyPaymentService $dummyPaymentService,
    ) {}

    public function index(): View|RedirectResponse
    {
        $cart = $this->cartService->getCartWithItems();
        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $voucherCode = session('applied_voucher_code');
        $voucher = $voucherCode ? Voucher::where('code', $voucherCode)->first() : null;
        $summary = $this->cartService->summarize($cart, $voucher);
        $couriers = $this->shippingService->availableOptions($summary['total_weight_gram']);
        $paymentMethods = config('store.payment_methods', []);

        /** @var User|null $user */
        $user = Auth::user();
        $addresses = $user
            ? $user->addresses()->orderByDesc('is_default')->get()
            : collect();

        return view('store.checkout', compact(
            'cart',
            'summary',
            'couriers',
            'paymentMethods',
            'addresses'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $this->cartService->getCartWithItems();
        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $rules = [
            'address_id' => ['nullable', 'integer'],
            'courier' => ['required', 'string'],
            'payment_method' => ['required', 'string', 'in:'.implode(',', array_keys(config('store.payment_methods', [])))],
            'note' => ['nullable', 'string', 'max:500'],
        ];

        $usingSavedAddress = Auth::check() && $request->filled('address_id') && $request->input('address_id') !== 'new';
        if (! $usingSavedAddress) {
            $rules += [
                'penerima' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:150'],
                'phone' => ['required', 'string', 'max:30'],
                'provinsi' => ['required', 'string', 'max:100'],
                'kota' => ['required', 'string', 'max:100'],
                'kecamatan' => ['required', 'string', 'max:100'],
                'kode_pos' => ['required', 'string', 'max:15'],
                'alamat_lengkap' => ['required', 'string', 'max:500'],
            ];
        }

        $validated = $request->validate($rules);

        if ($usingSavedAddress) {
            $addr = Address::where('user_id', Auth::id())->findOrFail((int) $validated['address_id']);
            $addressSnapshot = array_merge($addr->toSnapshot(), [
                'email' => Auth::user()->email,
            ]);
        } else {
            $addressSnapshot = [
                'penerima' => $validated['penerima'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'provinsi' => $validated['provinsi'],
                'kota' => $validated['kota'],
                'kecamatan' => $validated['kecamatan'],
                'kode_pos' => $validated['kode_pos'],
                'alamat_lengkap' => $validated['alamat_lengkap'],
            ];

            if (Auth::check() && $request->boolean('save_address')) {
                /** @var User $authUser */
                $authUser = Auth::user();
                Address::create(array_merge(
                    collect($addressSnapshot)->except('email')->toArray(),
                    [
                        'user_id' => $authUser->id,
                        'is_default' => $authUser->addresses()->count() === 0,
                    ]
                ));
            }
        }

        $voucherCode = session('applied_voucher_code');
        $voucher = $voucherCode ? Voucher::where('code', $voucherCode)->first() : null;

        try {
            $order = $this->orderService->createFromCart(
                cart: $cart,
                addressSnapshot: $addressSnapshot,
                courierCode: $validated['courier'],
                paymentMethod: $validated['payment_method'],
                voucher: $voucher,
                note: $validated['note'] ?? null,
                userId: Auth::id(),
            );
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        session()->forget('applied_voucher_code');
        $recentOrders = session('guest_orders', []);
        $recentOrders[] = $order->order_number;
        session(['guest_orders' => array_unique($recentOrders)]);

        return redirect()->route('payment.show', $order->order_number);
    }

    public function payment(string $orderNumber): View
    {
        $order = Order::with(['items', 'payment', 'shipment'])->where('order_number', $orderNumber)->firstOrFail();
        $this->authorizeOrderAccess($order);
        $paymentDetail = $this->dummyPaymentService->build($order);

        return view('store.payment', compact('order', 'paymentDetail'));
    }

    public function simulatePayment(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::with('payment')->where('order_number', $orderNumber)->firstOrFail();
        $this->authorizeOrderAccess($order);

        $action = $request->input('action', 'pay');

        try {
            if ($action === 'pay') {
                $this->orderService->markPaid($order, 'DUMMY-PAY-'.now()->timestamp);

                return redirect()->route('order.confirmation', $order->order_number)
                    ->with('success', 'Pembayaran berhasil dikonfirmasi (Mode Dummy).');
            }

            $paymentStatus = $action === 'expire' ? Payment::STATUS_KEDALUWARSA : Payment::STATUS_GAGAL;
            $this->orderService->cancelOrder($order, $paymentStatus);

            return redirect()->route('payment.show', $order->order_number)
                ->with('error', 'Pembayaran gagal / kedaluwarsa. Pesanan dibatalkan dan stok dikembalikan.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function webhook(Request $request): JsonResponse
    {
        $signature = $request->header('X-Webhook-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), (string) config('store.webhook_secret'));

        if (! $signature || ! hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Signature tidak valid.'], 401);
        }

        $validated = $request->validate([
            'order_number' => ['required', 'string', 'exists:orders,order_number'],
            'status' => ['required', 'in:berhasil,gagal,kedaluwarsa'],
            'provider_ref' => ['nullable', 'string'],
        ]);

        $order = Order::where('order_number', $validated['order_number'])->firstOrFail();

        if ($validated['status'] === 'berhasil') {
            $this->orderService->markPaid($order, $validated['provider_ref'] ?? null);
        } else {
            $this->orderService->cancelOrder($order, $validated['status']);
        }

        return response()->json(['message' => 'Webhook diproses.', 'order_status' => $order->fresh()->status]);
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::with(['items', 'payment', 'shipment'])->where('order_number', $orderNumber)->firstOrFail();
        $this->authorizeOrderAccess($order);

        return view('store.confirmation', compact('order'));
    }

    private function authorizeOrderAccess(Order $order): void
    {
        /** @var User|null $user */
        $user = Auth::user();
        if ($user && ($user->isAdmin() || $order->user_id === $user->id)) {
            return;
        }

        $guestOrders = session('guest_orders', []);
        if (in_array($order->order_number, $guestOrders, true)) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
    }
}
