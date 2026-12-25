@extends('layouts.store')

@section('title', 'Pembayaran '.$order->order_number.' — DoranMarketplace')

@section('content')
<div class="max-w-3xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-gutter-md">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant">Nomor Pesanan</p>
                <h1 class="font-headline text-headline-md text-on-surface tabular-nums">{{ $order->order_number }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                {{ $order->statusLabel() }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md p-gutter-md rounded bg-surface border border-outline-variant">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant">Total Tagihan</p>
                <p class="font-headline text-headline-lg text-accent tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</p>
            </div>
            <div>
                <p class="font-label text-label-sm text-on-surface-variant">Batas Waktu Bayar</p>
                <p class="font-title text-title-md text-on-surface tabular-nums">{{ $order->payment_deadline_at?->format('d M Y, H:i') }} WIB</p>
                <p class="font-body text-body-sm text-on-surface-variant">Metode: {{ strtoupper(str_replace('_', ' ', $order->payment?->method ?? 'QRIS')) }}</p>
            </div>
        </div>

        @if($order->status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN)
            <div class="p-gutter-md rounded bg-primary-container/40 border border-primary/40 flex flex-col gap-gutter-sm">
                <p class="font-title text-title-md text-on-surface">Simulasi Pembayaran (Mode Sandbox / Dummy)</p>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Sesuai Modul Bagian 2.3 &amp; 6.1 No. 10, Anda dapat menguji alur pembayaran sukses maupun gagal/kedaluwarsa (yang otomatis mengembalikan stok produk).
                </p>
                <div class="flex flex-wrap gap-gutter-sm pt-2">
                    <form action="{{ route('payment.simulate', $order->order_number) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="pay">
                        <button type="submit" class="px-5 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90">
                            Bayar Sekarang (Simulasi Berhasil)
                        </button>
                    </form>
                    <form action="{{ route('payment.simulate', $order->order_number) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="expire">
                        <button type="submit" class="px-4 py-3 rounded border border-error text-error font-label text-label-md hover:bg-error-container">
                            Simulasi Kedaluwarsa
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="flex flex-wrap gap-gutter-sm">
                <a href="{{ route('order.confirmation', $order->order_number) }}" class="px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md">
                    Lihat Konfirmasi Pesanan
                </a>
                <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded border border-outline-variant text-on-surface font-label text-label-md">
                    Kembali ke Katalog
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
