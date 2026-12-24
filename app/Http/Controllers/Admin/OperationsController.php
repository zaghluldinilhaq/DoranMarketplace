<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OperationsController extends Controller
{
    public function customers(): View
    {
        $customers = User::where('role', 'pelanggan')
            ->withCount('orders')
            ->withSum(['orders' => fn ($q) => $q->where('status', '!=', Order::STATUS_DIBATALKAN)], 'total')
            ->latest()
            ->paginate(15);

        return view('admin.customers.index', compact('customers'));
    }

    public function returns(): View
    {
        $returns = ReturnRequest::with(['order', 'user'])->latest()->get();

        return view('admin.returns.index', compact('returns'));
    }

    public function updateReturn(Request $request, ReturnRequest $returnRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,disetujui,ditolak,selesai'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $returnRequest->update($validated);

        return back()->with('success', 'Status pengajuan retur diperbarui.');
    }

    public function reports(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $orders = Order::with('items')
            ->where('status', '!=', Order::STATUS_DIBATALKAN)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->latest()
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total'),
            'total_discount' => $orders->sum('discount'),
            'total_shipping' => $orders->sum('shipping_cost'),
        ];

        $daily = Order::where('status', '!=', Order::STATUS_DIBATALKAN)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('COUNT(*) as transaksi'), DB::raw('SUM(total) as omzet'))
            ->groupBy('tanggal')
            ->orderByDesc('tanggal')
            ->get();

        return view('admin.reports.index', compact('orders', 'summary', 'daily', 'from', 'to'));
    }

    public function exportReportsCsv(Request $request): StreamedResponse
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $orders = Order::with('payment')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->orderBy('created_at')
            ->get();

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No Pesanan', 'Tanggal', 'Penerima', 'Subtotal', 'Ongkir', 'Diskon', 'Total', 'Status', 'Pembayaran']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->address['penerima'] ?? '-',
                    $order->subtotal,
                    $order->shipping_cost,
                    $order->discount,
                    $order->total,
                    $order->status,
                    $order->payment?->status ?? '-',
                ]);
            }

            fclose($handle);
        }, "laporan-penjualan-doranmarketplace-{$from}-sd-{$to}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function settings(): View
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'store_tagline' => ['required', 'string', 'max:300'],
            'store_address' => ['required', 'string', 'max:300'],
            'whatsapp' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'discord' => ['nullable', 'string', 'max:255'],
            'youtube' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $val) {
            Setting::setValue($key, $val);
        }

        return back()->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
