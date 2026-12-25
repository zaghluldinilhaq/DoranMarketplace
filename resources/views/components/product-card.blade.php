@props(['product'])

<a href="{{ route('product.show', $product->slug) }}" class="group flex flex-col h-full bg-surface-container-low border border-outline-variant rounded-md overflow-hidden hover:border-primary transition-colors">
    <div class="aspect-square w-full bg-surface-container overflow-hidden relative">
        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @if($product->total_stock <= 0)
            <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-error-container text-on-error-container font-label text-label-sm">Stok Habis</span>
        @elseif($product->discount_percent > 0)
            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">-{{ $product->discount_percent }}%</span>
        @endif
    </div>
    <div class="p-3 flex flex-col gap-gutter-xs flex-1 justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h3 class="font-title text-title-md text-on-surface line-clamp-2">{{ $product->name }}</h3>
            <div class="flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-[16px] text-warning" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">
                    {{ number_format($product->average_rating, 1) }} ({{ $product->reviews_count ?? 0 }})
                </span>
            </div>
        </div>
        <div class="flex flex-wrap items-baseline gap-gutter-sm pt-1">
            <span class="font-label text-label-lg text-on-surface tabular-nums">{{ \App\Support\Money::rupiah($product->effective_price) }}</span>
            @if($product->discount_price && $product->discount_price < $product->price)
                <span class="font-label text-label-sm text-on-surface-variant line-through tabular-nums">{{ \App\Support\Money::rupiah($product->price) }}</span>
            @endif
        </div>
    </div>
</a>
