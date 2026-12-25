@extends('layouts.store')

@section('title', 'Konfirmasi Pesanan '.$order->order_number.' — DoranMarketplace')

@section('content')
<div class="max-w-3xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-lg">
        <div class="flex items-center gap-gutter-md border-b border-outline-variant pb-gutter-md">
            <span class="w-12 h-12 rounded-full bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">check_circle</span>
            </span>
            <div>
                <h1 class="font-headline text-headline-md text-on-surface">Pesanan Dikonfirmasi!</h1>
                <p class="font-body text-body-md text-on-surface-variant">Nomor Pesanan: <strong class="text-on-surface tabular-nums">{{ $order->order_number }}</strong></p>
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <h2 class="font-title text-title-md text-on-surface">Rincian Item</h2>
            @foreach($order->items as $item)
                <div class="flex justify-between text-body-sm py-1 border-b border-outline-variant/50">
                    <span class="text-on-surface-variant">{{ $item->product_name }} ({{ $item->variant_name }}) × {{ $item->qty }}</span>
                    <span class="text-on-surface tabular-nums">{{ \App\Support\Money::rupiah($item->line_total) }}</span>
                </div>
            @endforeach
            <div class="flex justify-between font-title text-title-md pt-2">
                <span>Total Dibayar</span>
                <span class="text-accent tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</span>
            </div>
        </div>

        <div class="text-body-sm text-on-surface-variant bg-surface p-gutter-md rounded border border-outline-variant">
            <p class="font-semibold text-on-surface mb-1">Dikirim ke:</p>
            <p>{{ $order->address['penerima'] ?? '-' }} ({{ $order->address['phone'] ?? '-' }})</p>
            <p>{{ $order->address['alamat_lengkap'] ?? '' }}, {{ $order->address['kota'] ?? '' }}, {{ $order->address['provinsi'] ?? '' }}</p>
            <p class="mt-2">Kurir: <strong>{{ $order->shipment?->courier }} {{ $order->shipment?->service }}</strong></p>
        </div>

        <div class="flex flex-wrap gap-gutter-sm">
            <a href="{{ route('catalog.index') }}" class="px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90">
                Lanjut Belanja
            </a>
            @auth
                <a href="{{ route('account.orders.show', $order->order_number) }}" class="px-6 py-3 rounded border border-primary text-primary font-label text-label-lg hover:bg-primary-container">
                    Lacak Pesanan
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
