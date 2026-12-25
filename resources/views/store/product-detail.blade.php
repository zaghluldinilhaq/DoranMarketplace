@extends('layouts.store')

@section('title', $product->name.' — DoranMarketplace')

@section('content')
<div class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-xl">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs text-body-sm text-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
        @if($product->category)
            <a href="{{ route('catalog.index', ['kategori' => $product->category->slug]) }}" class="hover:text-primary">{{ $product->category->name }}</a>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
        @endif
        <span class="text-on-surface font-medium">{{ $product->name }}</span>
    </nav>

    @php
        $firstVariant = $product->variants->first();
        $totalStock = $product->total_stock;
    @endphp

    <!-- Main Split Section (50/50) -->
    <section aria-label="Informasi produk" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-xl items-start">
        <div class="flex flex-col gap-gutter-md">
            <div class="aspect-square w-full rounded-md overflow-hidden bg-surface-container-low border border-outline-variant">
                <img id="pdp-main-img" src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-gutter-sm">
                    @foreach($product->images as $idx => $img)
                        <button type="button" data-src="{{ $img->url }}" aria-label="Foto {{ $idx + 1 }}" class="pdp-thumb aspect-square rounded overflow-hidden {{ $idx === 0 ? 'border-2 border-primary' : 'border border-outline-variant hover:border-primary' }} bg-surface-container-low">
                            <img src="{{ $img->url }}" alt="{{ $product->name }} foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm border-b border-outline-variant pb-gutter-md">
                <h1 class="font-headline text-headline-lg text-on-surface text-balance">{{ $product->name }}</h1>
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-[20px] text-warning" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                    <span class="font-label text-label-lg text-on-surface tabular-nums">{{ number_format($product->average_rating, 1) }}</span>
                    <span class="font-body text-body-md text-on-surface-variant tabular-nums">• {{ $product->reviews_count }} ulasan</span>
                </div>
                <div class="flex flex-wrap items-baseline gap-gutter-md pt-2">
                    <span id="pdp-price" class="font-headline text-headline-lg text-on-surface tabular-nums">{{ \App\Support\Money::rupiah($firstVariant?->price ?? $product->effective_price) }}</span>
                    @if($product->discount_price && $product->discount_price < $product->price)
                        <span class="font-body text-body-lg text-on-surface-variant line-through tabular-nums">{{ \App\Support\Money::rupiah($product->price) }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Hemat {{ $product->discount_percent }}%</span>
                    @endif
                </div>
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="flex flex-col gap-gutter-lg">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="variant_id" id="selected-variant-id" value="{{ $firstVariant?->id }}">

                @if($product->variants->isNotEmpty())
                    <div class="flex flex-col gap-gutter-sm">
                        <span class="font-title text-title-md text-on-surface">
                            Pilih Platform &amp; Edisi: <span id="selected-size-label" class="text-primary">{{ $firstVariant->name }}</span>
                        </span>
                        <div class="flex flex-wrap gap-gutter-sm">
                            @foreach($product->variants as $idx => $variant)
                                <button type="button"
                                    data-variant-id="{{ $variant->id }}"
                                    data-variant-name="{{ $variant->name }}"
                                    data-variant-price="{{ \App\Support\Money::rupiah($variant->price) }}"
                                    data-variant-stock="{{ $variant->stock }}"
                                    class="pdp-size-pill px-gutter-md py-2.5 rounded font-label text-label-lg {{ $idx === 0 ? 'border-2 border-primary bg-primary-container text-on-primary-container' : 'border border-outline-variant bg-surface text-on-surface hover:border-primary' }}">
                                    {{ $variant->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-title text-title-md text-on-surface">Jumlah</span>
                    <div class="flex items-center gap-gutter-md">
                        <div class="inline-flex items-center border border-outline-variant rounded bg-surface-container-low">
                            <button type="button" id="qty-minus" aria-label="Kurangi jumlah" class="w-10 h-10 flex items-center justify-center text-on-surface hover:bg-surface-container">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">remove</span>
                            </button>
                            <input type="number" id="qty-input" name="qty" value="1" min="1" max="{{ max(1, $firstVariant?->stock ?? 1) }}" class="w-14 text-center bg-transparent border-0 font-label text-label-lg text-on-surface tabular-nums focus:ring-0">
                            <button type="button" id="qty-plus" aria-label="Tambah jumlah" class="w-10 h-10 flex items-center justify-center text-on-surface hover:bg-surface-container">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                            </button>
                        </div>
                        <span id="pdp-stock-label" class="font-body text-body-sm text-on-surface-variant tabular-nums">
                            Stok tersedia: {{ $firstVariant?->stock ?? 0 }} unit
                        </span>
                    </div>
                </div>

                @if($totalStock > 0 && ($firstVariant?->stock ?? 0) > 0)
                    <div id="pdp-actions" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-2">
                        <button type="submit" name="action" value="cart" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded border border-primary text-primary bg-surface font-label text-label-lg hover:bg-primary-container transition-colors">
                            + Keranjang
                        </button>
                        <button type="submit" name="action" value="buy_now" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 active:scale-[0.98] transition-all">
                            BELI SEKARANG
                        </button>
                    </div>
                @else
                    <div class="p-3.5 rounded bg-error-container text-on-error-container font-label text-label-lg text-center">
                        Stok habis
                    </div>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-gutter-lg pt-1">
                <a href="{{ route('info.contact') }}" class="inline-flex items-center gap-gutter-sm text-primary hover:underline font-label text-label-md">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
                    <span>Chat WhatsApp</span>
                </a>
                @auth
                    <form action="{{ route('account.wishlist.toggle', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-gutter-sm {{ $isWishlisted ? 'text-error' : 'text-on-surface-variant hover:text-primary' }} font-label text-label-md">
                            <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ $isWishlisted ? 1 : 0 }};" aria-hidden="true">favorite</span>
                            <span>{{ $isWishlisted ? 'Tersimpan di Wishlist' : 'Wishlist' }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-sm text-on-surface-variant hover:text-primary font-label text-label-md">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">favorite</span>
                        <span>Wishlist</span>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Bottom Section: Horizontal Tabs -->
    <section aria-label="Detail tambahan produk" class="flex flex-col gap-gutter-md border-t border-outline-variant pt-gutter-lg">
        <div role="tablist" aria-label="Informasi game" class="flex items-center gap-gutter-lg border-b border-outline-variant overflow-x-auto no-scrollbar">
            <button type="button" role="tab" aria-selected="true" data-tab="deskripsi" class="pdp-tab pb-3 border-b-2 border-primary text-primary font-title text-title-md shrink-0">Deskripsi</button>
            <button type="button" role="tab" aria-selected="false" data-tab="spesifikasi" class="pdp-tab pb-3 border-b-2 border-surface text-on-surface-variant hover:text-on-surface font-title text-title-md shrink-0">Spesifikasi</button>
            <button type="button" role="tab" aria-selected="false" data-tab="ulasan" class="pdp-tab pb-3 border-b-2 border-surface text-on-surface-variant hover:text-on-surface font-title text-title-md shrink-0">Ulasan ({{ $product->reviews_count }})</button>
        </div>

        <div id="panel-deskripsi" role="tabpanel" class="pdp-panel max-w-prose flex flex-col gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface-variant whitespace-pre-line">{{ $product->description }}</p>
        </div>

        <div id="panel-spesifikasi" role="tabpanel" class="pdp-panel hidden max-w-xl">
            <dl class="grid grid-cols-2 gap-y-3 gap-x-gutter-md text-body-md">
                <dt class="text-on-surface-variant">Kategori</dt>
                <dd class="text-on-surface font-medium">{{ $product->category?->name ?? '-' }}</dd>
                <dt class="text-on-surface-variant">Berat Pengiriman</dt>
                <dd class="text-on-surface font-medium">{{ $product->weight_gram > 0 ? $product->weight_gram.' gram' : 'Produk Digital (Instan)' }}</dd>
                <dt class="text-on-surface-variant">Varian Tersedia</dt>
                <dd class="text-on-surface font-medium">{{ $product->variants->pluck('name')->implode(', ') }}</dd>
            </dl>
        </div>

        <div id="panel-ulasan" role="tabpanel" class="pdp-panel hidden grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            @forelse($product->reviews as $review)
                <article class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-title text-title-md text-on-surface">{{ $review->user?->name ?? 'Pembeli' }}</span>
                        <span class="flex items-center gap-1 font-label text-label-sm text-warning">
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
                            {{ $review->rating }}/5
                        </span>
                    </div>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $review->comment }}</p>
                </article>
            @empty
                <p class="text-body-sm text-on-surface-variant">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </div>
    </section>

    <!-- Produk Serupa -->
    <section aria-labelledby="heading-serupa" class="flex flex-col gap-gutter-md pt-gutter-md">
        <h2 id="heading-serupa" class="font-headline text-headline-md text-on-surface">Produk Serupa</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
            @foreach($relatedProducts as $rel)
                <x-product-card :product="$rel" />
            @endforeach
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const mainImg = document.getElementById('pdp-main-img');
        const thumbs = document.querySelectorAll('.pdp-thumb');
        thumbs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const src = btn.getAttribute('data-src');
                if (src) mainImg.src = src;
                thumbs.forEach((t) => {
                    t.classList.remove('border-2', 'border-primary');
                    t.classList.add('border', 'border-outline-variant');
                });
                btn.classList.remove('border', 'border-outline-variant');
                btn.classList.add('border-2', 'border-primary');
            });
        });

        const variantInput = document.getElementById('selected-variant-id');
        const sizeLabel = document.getElementById('selected-size-label');
        const priceEl = document.getElementById('pdp-price');
        const stockEl = document.getElementById('pdp-stock-label');
        const qtyInput = document.getElementById('qty-input');
        let maxStock = Number(qtyInput?.max || 1);

        document.querySelectorAll('.pdp-size-pill').forEach((pill) => {
            pill.addEventListener('click', () => {
                variantInput.value = pill.getAttribute('data-variant-id');
                sizeLabel.textContent = pill.getAttribute('data-variant-name');
                priceEl.textContent = pill.getAttribute('data-variant-price');
                maxStock = Number(pill.getAttribute('data-variant-stock') || 0);
                stockEl.textContent = 'Stok tersedia: ' + maxStock + ' unit';
                qtyInput.max = Math.max(1, maxStock);
                if (Number(qtyInput.value) > maxStock) {
                    qtyInput.value = Math.max(1, maxStock);
                }

                document.querySelectorAll('.pdp-size-pill').forEach((p) => {
                    p.classList.remove('border-2', 'border-primary', 'bg-primary-container', 'text-on-primary-container');
                    p.classList.add('border', 'border-outline-variant', 'bg-surface', 'text-on-surface');
                });
                pill.classList.remove('border', 'border-outline-variant', 'bg-surface', 'text-on-surface');
                pill.classList.add('border-2', 'border-primary', 'bg-primary-container', 'text-on-primary-container');
            });
        });

        document.getElementById('qty-minus')?.addEventListener('click', () => {
            const val = Number(qtyInput.value || 1);
            if (val > 1) qtyInput.value = String(val - 1);
        });
        document.getElementById('qty-plus')?.addEventListener('click', () => {
            const val = Number(qtyInput.value || 1);
            if (val < maxStock) qtyInput.value = String(val + 1);
        });

        const tabs = document.querySelectorAll('.pdp-tab');
        const panels = document.querySelectorAll('.pdp-panel');
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-tab');
                tabs.forEach((t) => {
                    const active = t === tab;
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    t.classList.toggle('border-primary', active);
                    t.classList.toggle('text-primary', active);
                    t.classList.toggle('border-surface', !active);
                    t.classList.toggle('text-on-surface-variant', !active);
                });
                panels.forEach((p) => p.classList.toggle('hidden', p.id !== 'panel-' + target));
            });
        });
    })();
</script>
@endpush
