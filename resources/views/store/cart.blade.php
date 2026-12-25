@extends('layouts.store')

@section('title', 'Keranjang Belanja — DoranMarketplace')

@section('content')
<div class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="border-b border-outline-variant pb-gutter-md">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-surface-variant mb-1">
            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            <span class="text-on-surface font-medium">Keranjang</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">Keranjang Belanja</h1>
    </div>

    @if($summary['items']->isEmpty())
        <div class="p-gutter-xl rounded-md bg-surface-container-low border border-outline-variant text-center flex flex-col items-center gap-gutter-md">
            <span class="material-symbols-outlined text-[56px] text-on-surface-variant" aria-hidden="true">shopping_bag</span>
            <h2 class="font-title text-title-lg text-on-surface">Keranjang Anda masih kosong</h2>
            <p class="font-body text-body-md text-on-surface-variant max-w-md">Jelajahi koleksi game PS5, PC Steam key, voucher, dan perlengkapan gaming terbaik di DoranMarketplace.</p>
            <a href="{{ route('catalog.index') }}" class="px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start">
            <!-- Daftar Item Keranjang -->
            <div class="lg:col-span-2 flex flex-col gap-gutter-md">
                @foreach($summary['items'] as $item)
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md p-gutter-md rounded-md bg-surface-container-low border border-outline-variant">
                        <div class="flex items-center gap-gutter-md min-w-0">
                            <img src="{{ $item->product?->primary_image_url }}" alt="{{ $item->product?->name }}" class="w-20 h-20 rounded object-cover bg-surface-container shrink-0">
                            <div class="flex flex-col gap-1 min-w-0">
                                <a href="{{ route('product.show', $item->product->slug) }}" class="font-title text-title-md text-on-surface hover:text-primary truncate">
                                    {{ $item->product?->name }}
                                </a>
                                <span class="font-body text-body-sm text-on-surface-variant">
                                    Edisi: {{ $item->variant?->name ?? 'Standar' }} • Stok: {{ $item->variant?->stock ?? 0 }}
                                </span>
                                <span class="font-label text-label-md text-primary tabular-nums">
                                    {{ \App\Support\Money::rupiah($item->unit_price) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-gutter-md self-end sm:self-center shrink-0">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="inline-flex items-center border border-outline-variant rounded bg-surface">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="qty" value="{{ $item->qty - 1 }}" aria-label="Kurangi jumlah" class="w-9 h-9 flex items-center justify-center text-on-surface hover:bg-surface-container">-</button>
                                <span class="w-10 text-center font-label text-label-md tabular-nums">{{ $item->qty }}</span>
                                <button type="submit" name="qty" value="{{ $item->qty + 1 }}" aria-label="Tambah jumlah" class="w-9 h-9 flex items-center justify-center text-on-surface hover:bg-surface-container">+</button>
                            </form>

                            <span class="font-label text-label-lg text-on-surface tabular-nums min-w-[110px] text-right">
                                {{ \App\Support\Money::rupiah($item->line_total) }}
                            </span>

                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Hapus item" class="w-9 h-9 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:text-error hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Ringkasan & Voucher -->
            <aside class="lg:col-span-1 bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-lg text-on-surface border-b border-outline-variant pb-3">Ringkasan Belanja</h2>

                <div class="flex flex-col gap-2 text-body-md">
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Subtotal</span>
                        <span class="font-semibold text-on-surface tabular-nums">{{ \App\Support\Money::rupiah($summary['subtotal']) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Estimasi Berat</span>
                        <span class="text-on-surface tabular-nums">{{ $summary['total_weight_gram'] > 0 ? $summary['total_weight_gram'].' gram' : 'Digital Instan' }}</span>
                    </div>
                    @if($summary['voucher'])
                        <div class="flex justify-between text-success">
                            <span>Voucher ({{ $summary['voucher']->code }})</span>
                            <span class="tabular-nums">-{{ \App\Support\Money::rupiah($summary['discount']) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Form Voucher -->
                @if($summary['voucher'])
                    <form action="{{ route('cart.voucher.remove') }}" method="POST" class="flex items-center justify-between p-2.5 rounded bg-success-container text-on-success-container text-label-sm">
                        @csrf
                        @method('DELETE')
                        <span>Kode <strong>{{ $summary['voucher']->code }}</strong> aktif</span>
                        <button type="submit" class="underline font-semibold">Hapus</button>
                    </form>
                @else
                    <form action="{{ route('cart.voucher.apply') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="code" placeholder="Kode voucher (mis. DORANMARKETPLACE10)" class="flex-1 rounded border-outline-variant bg-surface px-3 py-2 text-body-sm text-on-surface uppercase focus:border-primary focus:ring-primary">
                        <button type="submit" class="px-4 py-2 rounded border border-primary text-primary font-label text-label-md hover:bg-primary-container">Pakai</button>
                    </form>
                @endif

                <div class="border-t border-outline-variant pt-3 flex justify-between items-baseline">
                    <span class="font-title text-title-md text-on-surface">Total Sementara</span>
                    <span class="font-headline text-headline-md text-accent tabular-nums">
                        {{ \App\Support\Money::rupiah(max(0, $summary['subtotal'] - $summary['discount'])) }}
                    </span>
                </div>

                <a href="{{ route('checkout.index') }}" class="w-full py-3.5 px-gutter-lg rounded bg-accent text-on-accent font-label text-label-lg text-center hover:opacity-90 transition-opacity">
                    LANJUT CHECKOUT
                </a>
                <a href="{{ route('catalog.index') }}" class="text-center font-label text-label-md text-primary hover:underline">
                    Lanjut Belanja
                </a>
            </aside>
        </div>
    @endif
</div>
@endsection
