@extends('layouts.store')

@section('title', 'Katalog Game & Gear — DoranMarketplace')

@section('content')
<div class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            <span class="text-on-surface font-medium">Katalog Game</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">Semua Game &amp; Gear</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-gutter-lg items-start">
        <!-- Left Sidebar Filter (25%) -->
        <aside aria-label="Filter produk" class="lg:col-span-1 bg-surface-container-low border border-outline-variant rounded-md p-gutter-md">
            <form action="{{ route('catalog.index') }}" method="GET" class="flex flex-col gap-gutter-md">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                <input type="hidden" name="sort" value="{{ $sort }}">

                <div class="flex items-center justify-between border-b border-outline-variant pb-3">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">tune</span>
                        <h2 class="font-title text-title-md text-on-surface tracking-wide">FILTER</h2>
                    </div>
                    <a href="{{ route('catalog.index') }}" class="font-label text-label-sm text-primary hover:underline">Reset</a>
                </div>

                <details open class="group border-b border-outline-variant pb-gutter-md">
                    <summary class="flex items-center justify-between cursor-pointer list-none py-1">
                        <span class="font-title text-title-md text-on-surface">Kategori</span>
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant transition-transform group-open:rotate-180" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="pt-3 flex flex-col gap-2.5">
                        @foreach($categories as $cat)
                            <label class="flex items-center justify-between gap-gutter-sm cursor-pointer">
                                <span class="flex items-center gap-gutter-sm">
                                    <input type="checkbox" name="kategori[]" value="{{ $cat->slug }}" @checked(in_array($cat->slug, $selectedCategories)) class="rounded border-outline bg-surface text-primary focus:ring-primary">
                                    <span class="font-body text-body-sm text-on-surface">{{ $cat->name }}</span>
                                </span>
                                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $cat->products_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details open class="group border-b border-outline-variant pb-gutter-md">
                    <summary class="flex items-center justify-between cursor-pointer list-none py-1">
                        <span class="font-title text-title-md text-on-surface">Rentang Harga</span>
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant transition-transform group-open:rotate-180" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="pt-3 flex flex-col gap-gutter-sm">
                        <div class="grid grid-cols-2 gap-gutter-sm">
                            <div class="flex flex-col gap-1">
                                <label for="harga-min" class="font-label text-label-sm text-on-surface-variant">Min (Rp)</label>
                                <input id="harga-min" name="harga_min" value="{{ $minPrice ?: '' }}" type="number" min="0" placeholder="100000" class="w-full rounded border-outline-variant bg-surface px-2.5 py-1.5 text-body-sm text-on-surface tabular-nums focus:border-primary focus:ring-primary">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="harga-max" class="font-label text-label-sm text-on-surface-variant">Max (Rp)</label>
                                <input id="harga-max" name="harga_max" value="{{ $maxPrice ?: '' }}" type="number" min="0" placeholder="1500000" class="w-full rounded border-outline-variant bg-surface px-2.5 py-1.5 text-body-sm text-on-surface tabular-nums focus:border-primary focus:ring-primary">
                            </div>
                        </div>
                    </div>
                </details>

                <details open class="group border-b border-outline-variant pb-gutter-md">
                    <summary class="flex items-center justify-between cursor-pointer list-none py-1">
                        <span class="font-title text-title-md text-on-surface">Rating</span>
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant transition-transform group-open:rotate-180" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="pt-3 flex flex-col gap-2">
                        <label class="flex items-center gap-gutter-sm cursor-pointer">
                            <input type="checkbox" name="rating" value="4" @checked(request('rating') == '4') class="rounded border-outline bg-surface text-primary focus:ring-primary">
                            <span class="flex items-center gap-1">
                                @for($s = 0; $s < 4; $s++)
                                    <span class="material-symbols-outlined text-[16px] text-warning" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                                @endfor
                                <span class="font-body text-body-sm text-on-surface ml-1">4 ke atas</span>
                            </span>
                        </label>
                    </div>
                </details>

                <details open class="group">
                    <summary class="flex items-center justify-between cursor-pointer list-none py-1">
                        <span class="font-title text-title-md text-on-surface">Format &amp; Edisi</span>
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant transition-transform group-open:rotate-180" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="pt-3 flex flex-wrap gap-gutter-xs">
                        @foreach(['Digital' => 'Digital Key', 'Disc' => 'Fisik / Disc', 'Deluxe' => 'Deluxe'] as $val => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="format" value="{{ $val }}" @checked(request('format') === $val) class="sr-only peer">
                                <span class="inline-block px-3 py-1 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary">
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <button type="submit" class="w-full py-2.5 px-4 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90 transition-opacity">
                    Terapkan Filter
                </button>
            </form>
        </aside>

        <!-- Main Grid (75%) -->
        <section aria-label="Daftar produk" class="lg:col-span-3 flex flex-col gap-gutter-md">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pb-2">
                <p class="font-body text-body-md text-on-surface-variant tabular-nums">
                    Menampilkan <span class="font-semibold text-on-surface">{{ $products->total() }}</span> produk
                    @if(request('q'))
                        untuk "<span class="text-primary">{{ request('q') }}</span>"
                    @endif
                </p>
                <form method="GET" action="{{ route('catalog.index') }}" class="flex items-center gap-gutter-sm">
                    @foreach(request()->except(['sort', 'page']) as $k => $v)
                        @if(is_array($v))
                            @foreach($v as $item)
                                <input type="hidden" name="{{ $k }}[]" value="{{ $item }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    @endforeach
                    <label for="sort-select" class="font-label text-label-md text-on-surface-variant shrink-0">Urutkan:</label>
                    <select id="sort-select" name="sort" onchange="this.form.submit()" class="rounded border-outline-variant bg-surface-container-low py-2 pl-3 pr-8 text-body-sm font-medium text-on-surface focus:border-primary focus:ring-primary">
                        <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                        <option value="terlaris" @selected($sort === 'terlaris')>Terlaris</option>
                        <option value="termurah" @selected($sort === 'termurah')>Termurah</option>
                        <option value="termahal" @selected($sort === 'termahal')>Termahal</option>
                    </select>
                </form>
            </div>

            @if($products->isEmpty())
                <div class="p-gutter-xl rounded-md bg-surface-container-low border border-outline-variant text-center flex flex-col items-center gap-gutter-md">
                    <span class="material-symbols-outlined text-[48px] text-on-surface-variant" aria-hidden="true">search_off</span>
                    <p class="font-title text-title-lg text-on-surface">Produk tidak ditemukan</p>
                    <p class="font-body text-body-sm text-on-surface-variant">Coba ubah kata kunci pencarian atau reset filter di samping.</p>
                    <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md">Reset Filter</a>
                </div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="pt-gutter-md">
                    {{ $products->links() }}
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
