@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="font-headline text-2xl font-bold">Kelola Pesanan</h1>
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari No. Pesanan..." class="rounded border-outline-variant bg-surface-container-low text-sm">
        <select name="status" class="rounded border-outline-variant bg-surface-container-low text-sm">
            <option value="">Semua Status</option>
            @foreach(['menunggu_pembayaran', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary text-sm font-semibold">Filter</button>
    </form>
</div>

<div class="rounded-lg bg-surface-container-low border border-outline-variant overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-on-surface-variant border-b border-outline-variant">
            <tr>
                <th class="p-3">No. Pesanan</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Pembeli</th>
                <th class="p-3">Total</th>
                <th class="p-3">Status</th>
                <th class="p-3">Resi</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/50">
            @foreach($orders as $order)
                <tr>
                    <td class="p-3 font-semibold tabular-nums">{{ $order->order_number }}</td>
                    <td class="p-3 text-on-surface-variant">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">{{ $order->address['penerima'] ?? $order->user?->name ?? 'Tamu' }}</td>
                    <td class="p-3 tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</td>
                    <td class="p-3"><span class="px-2 py-0.5 rounded bg-primary-container text-on-primary-container text-xs">{{ $order->statusLabel() }}</span></td>
                    <td class="p-3 text-accent">{{ $order->shipment?->tracking_number ?: '-' }}</td>
                    <td class="p-3 flex gap-3">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-primary hover:underline">Detail</a>
                        <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="text-accent hover:underline">Cetak</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $orders->links() }}
@endsection
