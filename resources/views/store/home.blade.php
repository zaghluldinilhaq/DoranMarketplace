@extends('layouts.store')

@section('title', 'DoranMarketplace — Toko Game Digital & Konsol Modern')

@section('content')
    <!-- Hero Section: Promotional Banner Slider -->
    <section aria-label="Promo unggulan" class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg pt-gutter-md">
        <div class="relative rounded-lg overflow-hidden border border-outline-variant bg-surface-container">
            @php
                $firstBanner = $banners->first();
            @endphp
            <div id="hero-slider" class="relative w-full min-h-[260px] md:min-h-[360px] flex items-center">
                <img id="hero-img" src="{{ $firstBanner?->image_url ?? 'https://placehold.co/1200x400/131926/818CF8?text=DoranMarketplace' }}" alt="{{ $firstBanner?->title ?? 'Banner DoranMarketplace' }}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-surface/95 via-surface/75 to-surface/15"></div>

                <div class="relative z-10 p-gutter-lg md:p-gutter-xl max-w-lg flex flex-col items-start gap-gutter-md">
                    <span id="hero-badge" class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                        {{ $firstBanner?->badge_text ?? 'Winter Game Sale' }}
                    </span>
                    <h1 id="hero-title" class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
                        {{ $firstBanner?->title ?? 'Level Up Koleksi Game Kamu' }}
                    </h1>
                    <p id="hero-subtitle" class="font-body text-body-md text-on-surface-variant text-pretty">
                        {{ $firstBanner?->subtitle ?? 'Diskon hingga 35% untuk game PS5, PC Steam key instan, dan perangkat gaming resmi.' }}
                    </p>
                    <a id="hero-link" href="{{ $firstBanner?->link ?? route('catalog.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 active:scale-[0.98] transition-all">
                        Belanja Sekarang
                    </a>
                </div>
            </div>

            @if($banners->count() > 1)
                <div class="absolute bottom-3 right-4 z-10 flex items-center gap-2" role="tablist" aria-label="Pilih slide promo">
                    @foreach($banners as $idx => $banner)
                        <button type="button" data-slide="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" class="hero-dot {{ $idx === 0 ? 'w-6 bg-accent' : 'w-2 bg-on-surface/40' }} h-2 rounded-full transition-all"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Popular Categories: 5 Minimal Icon Cards -->
    <section aria-labelledby="heading-kategori" class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between">
            <h2 id="heading-kategori" class="font-headline text-headline-md text-on-surface">Kategori Populer</h2>
        </div>

        <div class="grid grid-cols-5 gap-gutter-xs sm:gap-gutter-md items-stretch">
            @foreach($categories->take(4) as $cat)
                <a href="{{ route('catalog.index', ['kategori' => $cat->slug]) }}" class="min-w-0 flex flex-col items-center justify-center gap-gutter-xs sm:gap-gutter-sm py-2.5 px-1 sm:p-3 rounded-md bg-surface-container-low border border-outline-variant hover:border-primary transition-colors text-center">
                    <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px] sm:text-[22px]" aria-hidden="true">{{ $cat->icon ?: 'sports_esports' }}</span>
                    </span>
                    <span class="font-label text-label-sm text-on-surface truncate max-w-full">{{ $cat->name }}</span>
                </a>
            @endforeach

            <a href="{{ route('catalog.index', ['promo' => 1]) }}" class="min-w-0 flex flex-col items-center justify-center gap-gutter-xs sm:gap-gutter-sm py-2.5 px-1 sm:p-3 rounded-md bg-surface-container-low border border-outline-variant hover:border-primary transition-colors text-center">
                <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-warning-container text-on-warning-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px] sm:text-[22px]" aria-hidden="true">local_offer</span>
                </span>
                <span class="font-label text-label-sm text-on-surface truncate max-w-full">Promo</span>
            </a>
        </div>
    </section>

    <!-- Product Grid 1: Produk Terlaris -->
    <section aria-labelledby="heading-terlaris" class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-baseline justify-between gap-gutter-md">
            <h2 id="heading-terlaris" class="font-headline text-headline-md text-on-surface">Produk Terlaris</h2>
            <a href="{{ route('catalog.index', ['sort' => 'terlaris']) }}" class="font-label text-label-md text-primary hover:underline shrink-0">Lihat Semua</a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
            @foreach($bestSellers as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <!-- Product Grid 2: Produk Terbaru -->
    <section aria-labelledby="heading-terbaru" class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-baseline justify-between gap-gutter-md">
            <h2 id="heading-terbaru" class="font-headline text-headline-md text-on-surface">Produk Terbaru</h2>
            <a href="{{ route('catalog.index', ['sort' => 'terbaru']) }}" class="font-label text-label-md text-primary hover:underline shrink-0">Lihat Semua</a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
            @foreach($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <!-- Trust Badges: 3-Column Value Proposition Bar -->
    <section aria-label="Keunggulan belanja" class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-stretch">
            <article class="flex items-start gap-gutter-md p-gutter-md bg-surface-container-low border border-outline-variant rounded-md h-full">
                <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">bolt</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-title text-title-md text-on-surface">Kirim Kode Instan</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Key digital &amp; voucher masuk otomatis dalam hitungan detik.</p>
                </div>
            </article>

            <article class="flex items-start gap-gutter-md p-gutter-md bg-surface-container-low border border-outline-variant rounded-md h-full">
                <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">verified_user</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-title text-title-md text-on-surface">Pembayaran Aman</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Verifikasi otomatis QRIS, Virtual Account, &amp; E-Wallet.</p>
                </div>
            </article>

            <article class="flex items-start gap-gutter-md p-gutter-md bg-surface-container-low border border-outline-variant rounded-md h-full">
                <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">autorenew</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-title text-title-md text-on-surface">Garansi Resmi</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">100% produk original dan garansi tukar unit 14 hari.</p>
                </div>
            </article>
        </div>
    </section>
@endsection

@push('scripts')
@php
    $heroSlides = $banners->map(fn ($b) => [
        'title' => $b->title,
        'subtitle' => $b->subtitle,
        'badge' => $b->badge_text,
        'image' => $b->image_url,
        'link' => $b->link ?: route('catalog.index'),
    ])->values();
@endphp
<script>
    (function () {
        const slides = @json($heroSlides);

        if (slides.length <= 1) return;

        const titleEl = document.getElementById('hero-title');
        const subtitleEl = document.getElementById('hero-subtitle');
        const badgeEl = document.getElementById('hero-badge');
        const imgEl = document.getElementById('hero-img');
        const linkEl = document.getElementById('hero-link');
        const dots = document.querySelectorAll('.hero-dot');

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = Number(dot.getAttribute('data-slide'));
                const slide = slides[idx];
                if (!slide) return;
                titleEl.textContent = slide.title;
                subtitleEl.textContent = slide.subtitle || '';
                badgeEl.textContent = slide.badge || 'Promo';
                imgEl.src = slide.image;
                linkEl.href = slide.link;

                dots.forEach((d, i) => {
                    const active = i === idx;
                    d.setAttribute('aria-selected', active ? 'true' : 'false');
                    d.classList.toggle('w-6', active);
                    d.classList.toggle('w-2', !active);
                    d.classList.toggle('bg-accent', active);
                    d.classList.toggle('bg-on-surface/40', !active);
                });
            });
        });
    })();
</script>
@endpush
