@extends('layouts.store')

@section('title', 'Pesanan '.$order->order_number.' — DoranMarketplace')

@section('content')
<div class="max-w-4xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
        <div>
            <a href="{{ route('account.index') }}" class="text-label-sm text-primary hover:underline">← Kembali ke Akun Saya</a>
            <h1 class="font-headline text-headline-md text-on-surface mt-1 tabular-nums">Pesanan {{ $order->order_number }}</h1>
        </div>
        <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
            {{ $order->statusLabel() }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant text-body-sm">
            <h2 class="font-title text-title-md text-on-surface mb-2">Alamat &amp; Pengiriman</h2>
            <p class="font-semibold">{{ $order->address['penerima'] ?? '-' }} ({{ $order->address['phone'] ?? '-' }})</p>
            <p class="text-on-surface-variant">{{ $order->address['alamat_lengkap'] ?? '' }}, {{ $order->address['kota'] ?? '' }}</p>
            <p class="mt-2">Kurir: <strong>{{ $order->shipment?->courier }} {{ $order->shipment?->service }}</strong></p>
            <p>No. Resi: <strong class="text-accent">{{ $order->shipment?->tracking_number ?: 'Belum tersedia' }}</strong></p>
        </div>

        <div class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant text-body-sm">
            <h2 class="font-title text-title-md text-on-surface mb-2">Ringkasan Pembayaran</h2>
            <div class="flex justify-between"><span>Subtotal</span><span class="tabular-nums">{{ \App\Support\Money::rupiah($order->subtotal) }}</span></div>
            <div class="flex justify-between"><span>Ongkos Kirim</span><span class="tabular-nums">{{ \App\Support\Money::rupiah($order->shipping_cost) }}</span></div>
            <div class="flex justify-between"><span>Diskon</span><span class="tabular-nums">-{{ \App\Support\Money::rupiah($order->discount) }}</span></div>
            <div class="flex justify-between font-title text-title-md text-accent pt-2 border-t border-outline-variant mt-2">
                <span>Total</span><span class="tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</span>
            </div>
        </div>
    </div>

    <!-- Aksi Pesanan -->
    <div class="flex flex-wrap gap-3">
        @if($order->status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN)
            <a href="{{ route('payment.show', $order->order_number) }}" class="px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-md">
                Lanjutkan Pembayaran
            </a>
        @endif

        @if($order->canBeCancelled())
            <form action="{{ route('account.orders.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded border border-error text-error font-label text-label-md hover:bg-error-container">
                    Batalkan Pesanan
                </button>
            </form>
        @endif

        @if($order->status === \App\Models\Order::STATUS_DIKIRIM)
            <form action="{{ route('account.orders.complete', $order->order_number) }}" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded bg-success text-on-success font-label text-label-md">
                    Pesanan Diterima (Selesaikan)
                </button>
            </form>
        @endif
    </div>

    <!-- Daftar Produk & Form Ulasan (Tahap 2) -->
    <div class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        <h2 class="font-title text-title-md text-on-surface">Produk dalam Pesanan</h2>
        @foreach($order->items as $item)
            <div class="p-3 rounded bg-surface border border-outline-variant flex flex-col gap-3">
                <div class="flex justify-between text-body-md">
                    <span>{{ $item->product_name }} ({{ $item->variant_name }}) × {{ $item->qty }}</span>
                    <span class="font-semibold tabular-nums">{{ \App\Support\Money::rupiah($item->line_total) }}</span>
                </div>

                @if($order->status === \App\Models\Order::STATUS_SELESAI && $item->product_id && !in_array($item->product_id, $reviewedProductIds))
                    <form action="{{ route('account.orders.review', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="border-t border-outline-variant pt-3 flex flex-col gap-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                        <p class="font-label text-label-sm text-primary">Tulis Ulasan &amp; Rating</p>
                        <div class="flex flex-wrap gap-2 items-center">
                            <select name="rating" class="rounded border-outline-variant bg-surface-container-low text-body-sm">
                                <option value="5">5 Bintang - Sangat Puas</option>
                                <option value="4">4 Bintang - Puas</option>
                                <option value="3">3 Bintang - Cukup</option>
                                <option value="2">2 Bintang - Kurang</option>
                                <option value="1">1 Bintang - Buruk</option>
                            </select>
                            <input type="file" name="photo" accept="image/*" class="text-label-sm text-on-surface-variant">
                        </div>
                        <textarea name="comment" rows="2" required placeholder="Ceritakan pengalaman Anda..." class="rounded border-outline-variant bg-surface-container-low text-body-sm"></textarea>
                        <button type="submit" class="self-start px-4 py-2 rounded bg-primary text-on-primary font-label text-label-sm">Kirim Ulasan</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Pengajuan Retur & Refund (Tahap 2) -->
    @if($order->status === \App\Models\Order::STATUS_SELESAI)
        <div class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-md text-on-surface">Retur &amp; Pengembalian Dana</h2>
            @if($order->returnRequest)
                <p class="text-body-sm text-on-surface-variant">
                    Status pengajuan retur: <strong class="text-accent uppercase">{{ $order->returnRequest->status }}</strong>
                    — {{ $order->returnRequest->reason }}
                    @if($order->returnRequest->admin_note)
                        (Catatan Admin: {{ $order->returnRequest->admin_note }})
                    @endif
                </p>
            @else
                <form action="{{ route('account.orders.return', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-2">
                    @csrf
                    <textarea name="reason" rows="2" required placeholder="Jelaskan alasan retur / kendala produk..." class="rounded border-outline-variant bg-surface text-body-sm"></textarea>
                    <input type="file" name="evidence_image" accept="image/*" class="text-label-sm text-on-surface-variant">
                    <button type="submit" class="self-start px-4 py-2 rounded border border-warning text-warning font-label text-label-sm">Ajukan Retur</button>
                </form>
            @endif
        </div>
    @endif
</div>
@endsection
