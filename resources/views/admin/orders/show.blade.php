@extends('layouts.admin')

@section('title', 'Detail Pesanan '.$order->order_number)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary hover:underline">← Kembali</a>
        <h1 class="font-headline text-2xl font-bold mt-1 tabular-nums">Pesanan {{ $order->order_number }}</h1>
    </div>
    <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="px-4 py-2 rounded border border-accent text-accent text-sm font-semibold">
        Cetak Invoice &amp; Label Kirim
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 flex flex-col gap-4">
        <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
            <h2 class="font-title text-base font-semibold mb-3">Item Pesanan</h2>
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm py-2 border-b border-outline-variant/50">
                    <span>{{ $item->product_name }} ({{ $item->variant_name }}) × {{ $item->qty }}</span>
                    <span class="tabular-nums font-semibold">{{ \App\Support\Money::rupiah($item->line_total) }}</span>
                </div>
            @endforeach
            <div class="mt-3 flex flex-col gap-1 text-sm">
                <div class="flex justify-between text-on-surface-variant"><span>Subtotal</span><span class="tabular-nums">{{ \App\Support\Money::rupiah($order->subtotal) }}</span></div>
                <div class="flex justify-between text-on-surface-variant"><span>Ongkir</span><span class="tabular-nums">{{ \App\Support\Money::rupiah($order->shipping_cost) }}</span></div>
                <div class="flex justify-between text-on-surface-variant"><span>Diskon</span><span class="tabular-nums">-{{ \App\Support\Money::rupiah($order->discount) }}</span></div>
                <div class="flex justify-between font-bold text-base text-accent pt-2 border-t border-outline-variant"><span>Total</span><span class="tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</span></div>
            </div>
        </div>

        <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant text-sm">
            <h2 class="font-title text-base font-semibold mb-2">Alamat Penerima</h2>
            <p class="font-semibold">{{ $order->address['penerima'] ?? '-' }} ({{ $order->address['phone'] ?? '-' }})</p>
            <p class="text-on-surface-variant">{{ $order->address['alamat_lengkap'] ?? '' }}, {{ $order->address['kecamatan'] ?? '' }}, {{ $order->address['kota'] ?? '' }}, {{ $order->address['provinsi'] ?? '' }} {{ $order->address['kode_pos'] ?? '' }}</p>
            @if($order->note)
                <p class="mt-2 text-warning">Catatan: {{ $order->note }}</p>
            @endif
        </div>
    </div>

    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="p-4 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-3">
        @csrf
        @method('PATCH')
        <h2 class="font-title text-base font-semibold">Ubah Status &amp; Input Resi</h2>

        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Status Pesanan</label>
            <select name="status" class="w-full rounded border-outline-variant bg-surface text-sm">
                @foreach(['menunggu_pembayaran', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $st)
                    <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Kurir</label>
            <input type="text" name="courier" value="{{ $order->shipment?->courier }}" class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>

        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Layanan</label>
            <input type="text" name="service" value="{{ $order->shipment?->service }}" class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>

        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Nomor Resi Pengiriman</label>
            <input type="text" name="tracking_number" value="{{ $order->shipment?->tracking_number }}" placeholder="Masukkan resi..." class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>

        <button type="submit" class="px-4 py-2.5 rounded bg-accent text-on-accent font-semibold text-sm">Simpan Pembaruan</button>
    </form>
</div>
@endsection
