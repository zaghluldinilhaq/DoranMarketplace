<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\NotificationService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly NotificationService $notificationService,
    ) {}

    public function index(Request $request): View
    {
        $query = Order::with(['user', 'payment', 'shipment'])->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where('order_number', 'like', "%{$search}%");
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items', 'payment', 'shipment', 'voucher']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu_pembayaran,dibayar,diproses,dikirim,selesai,dibatalkan'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'courier' => ['nullable', 'string', 'max:100'],
            'service' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            if ($validated['status'] === Order::STATUS_DIBATALKAN) {
                $this->orderService->cancelOrder($order);

                return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
            }

            if ($validated['status'] === Order::STATUS_DIBAYAR && $order->payment?->status === 'pending') {
                $this->orderService->markPaid($order);
            } else {
                $order->update(['status' => $validated['status']]);
            }

            if ($order->shipment) {
                $shipmentUpdate = [];
                if (! empty($validated['courier'])) {
                    $shipmentUpdate['courier'] = $validated['courier'];
                }
                if (! empty($validated['service'])) {
                    $shipmentUpdate['service'] = $validated['service'];
                }
                if (! empty($validated['tracking_number'])) {
                    $shipmentUpdate['tracking_number'] = $validated['tracking_number'];
                    $shipmentUpdate['status'] = 'dalam_pengiriman';
                    $shipmentUpdate['shipped_at'] ??= now();
                }
                if (! empty($shipmentUpdate)) {
                    $order->shipment->update($shipmentUpdate);
                }
            }

            if ($validated['status'] === Order::STATUS_DIKIRIM) {
                $resi = $validated['tracking_number'] ?? $order->shipment?->tracking_number ?? '-';
                $this->notificationService->notifyOrderEvent(
                    $order,
                    "Pesanan {$order->order_number} Dikirim",
                    "Pesanan Anda telah dikirim via {$order->shipment?->courier}. No. Resi: {$resi}."
                );
            }
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status pesanan dan data pengiriman diperbarui.');
    }

    public function printInvoice(Order $order): View
    {
        $order->load(['items', 'payment', 'shipment']);

        return view('admin.orders.print', compact('order'));
    }
}
