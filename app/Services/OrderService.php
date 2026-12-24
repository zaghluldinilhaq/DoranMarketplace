<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public function __construct(
        private readonly ShippingService $shippingService,
        private readonly NotificationService $notificationService,
    ) {}

    public function createFromCart(
        Cart $cart,
        array $addressSnapshot,
        string $courierCode,
        string $paymentMethod,
        ?Voucher $voucher = null,
        ?string $note = null,
        ?int $userId = null,
    ): Order {
        $order = DB::transaction(function () use (
            $cart,
            $addressSnapshot,
            $courierCode,
            $paymentMethod,
            $voucher,
            $note,
            $userId,
        ) {
            $cart->load(['items.product', 'items.variant']);
            if ($cart->items->isEmpty()) {
                throw new RuntimeException('Keranjang belanja Anda kosong.');
            }

            $subtotal = 0;
            $totalWeightGram = 0;
            $orderItemsPayload = [];

            foreach ($cart->items as $item) {
                $variant = ProductVariant::lockForUpdate()->find($item->variant_id);
                $product = $item->product;

                if (! $product || ! $product->is_active || ! $variant) {
                    throw new RuntimeException('Salah satu produk di keranjang tidak lagi tersedia.');
                }

                if ($variant->stock < $item->qty) {
                    throw new RuntimeException("Stok {$product->name} ({$variant->name}) tidak mencukupi.");
                }

                $variant->decrement('stock', $item->qty);

                $unitPrice = (int) $variant->price;
                $subtotal += $unitPrice * $item->qty;
                $totalWeightGram += ($product->weight_gram ?? 0) * $item->qty;

                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'variant_name' => $variant->name,
                    'price' => $unitPrice,
                    'qty' => $item->qty,
                ];
            }

            $shippingOptions = $this->shippingService->availableOptions($totalWeightGram);
            if (! isset($shippingOptions[$courierCode])) {
                throw new RuntimeException('Kurir pengiriman tidak valid.');
            }
            $chosenCourier = $shippingOptions[$courierCode];
            $shippingCost = $chosenCourier['cost'];

            $discount = 0;
            $appliedVoucherId = null;
            if ($voucher) {
                $lockedVoucher = Voucher::lockForUpdate()->find($voucher->id);
                if ($lockedVoucher && $lockedVoucher->isValidForSubtotal($subtotal)) {
                    $discount = $lockedVoucher->calculateDiscount($subtotal);
                    if ($discount > 0) {
                        $lockedVoucher->decrement('quota', 1);
                        $appliedVoucherId = $lockedVoucher->id;
                    }
                }
            }

            $total = max(0, $subtotal + $shippingCost - $discount);
            $orderNumber = 'NP-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'address' => $addressSnapshot,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => $discount,
                'total' => $total,
                'status' => Order::STATUS_MENUNGGU_PEMBAYARAN,
                'voucher_id' => $appliedVoucherId,
                'note' => $note,
                'payment_deadline_at' => now()->addHours((int) config('store.payment_expiry_hours', 24)),
            ]);

            foreach ($orderItemsPayload as $payload) {
                $order->items()->create($payload);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'provider_ref' => 'INV-'.$orderNumber,
                'amount' => $total,
                'status' => Payment::STATUS_PENDING,
            ]);

            Shipment::create([
                'order_id' => $order->id,
                'courier' => $chosenCourier['courier'],
                'service' => $chosenCourier['service'],
                'status' => 'menunggu_pembayaran',
            ]);

            $cart->items()->delete();

            return $order;
        });

        $this->notificationService->notifyOrderEvent(
            $order,
            "Pesanan {$order->order_number} Dibuat",
            "Pesanan Anda sebesar Rp ".number_format($order->total, 0, ',', '.')." menunggu pembayaran sebelum {$order->payment_deadline_at?->format('d M Y H:i')}."
        );

        return $order;
    }

    public function markPaid(Order $order, ?string $providerRef = null): Order
    {
        DB::transaction(function () use ($order, $providerRef) {
            $locked = Order::lockForUpdate()->with(['payment', 'shipment'])->findOrFail($order->id);

            if ($locked->status === Order::STATUS_DIBATALKAN) {
                throw new RuntimeException('Pesanan sudah dibatalkan.');
            }

            if ($locked->payment) {
                $locked->payment->update([
                    'status' => Payment::STATUS_BERHASIL,
                    'provider_ref' => $providerRef ?? $locked->payment->provider_ref,
                    'paid_at' => now(),
                ]);
            }

            if ($locked->status === Order::STATUS_MENUNGGU_PEMBAYARAN) {
                $locked->update(['status' => Order::STATUS_DIBAYAR]);
            }

            if ($locked->shipment && $locked->shipment->status === 'menunggu_pembayaran') {
                $locked->shipment->update(['status' => 'siap_diproses']);
            }
        });

        $order->refresh();
        $this->notificationService->notifyOrderEvent(
            $order,
            "Pembayaran {$order->order_number} Berhasil",
            'Pembayaran Anda telah kami terima. Pesanan segera diproses oleh tim DoranMarketplace.'
        );

        return $order;
    }

    public function cancelOrder(Order $order, string $paymentStatus = Payment::STATUS_GAGAL): Order
    {
        DB::transaction(function () use ($order, $paymentStatus) {
            $locked = Order::lockForUpdate()->with(['items', 'payment', 'voucher'])->findOrFail($order->id);

            if ($locked->status === Order::STATUS_DIBATALKAN) {
                return;
            }

            if (! $locked->canBeCancelled()) {
                throw new RuntimeException('Pesanan yang sudah diproses/dikirim tidak dapat dibatalkan.');
            }

            foreach ($locked->items as $item) {
                if ($item->variant_id) {
                    ProductVariant::where('id', $item->variant_id)->increment('stock', $item->qty);
                }
            }

            if ($locked->voucher_id) {
                Voucher::where('id', $locked->voucher_id)->increment('quota', 1);
            }

            $locked->update(['status' => Order::STATUS_DIBATALKAN]);

            if ($locked->payment && $locked->payment->status === Payment::STATUS_PENDING) {
                $locked->payment->update(['status' => $paymentStatus]);
            }
        });

        $order->refresh();
        $this->notificationService->notifyOrderEvent(
            $order,
            "Pesanan {$order->order_number} Dibatalkan",
            'Pesanan dibatalkan dan stok produk telah dikembalikan ke gudang.'
        );

        return $order;
    }
}
