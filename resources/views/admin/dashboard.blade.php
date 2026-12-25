@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="font-headline text-2xl font-bold text-on-surface">Dashboard Toko</h1>
    <span class="text-sm text-on-surface-variant">{{ now()->format('d M Y') }}</span>
</div>

<!-- 4 KPI Cards (Wireframe Bagian 5.4) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Omzet Hari Ini</p>
        <p class="font-headline text-2xl font-bold text-accent mt-1 tabular-nums">{{ \App\Support\Money::rupiah($todayRevenue) }}</p>
    </div>
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Pesanan Baru / Menunggu</p>
        <p class="font-headline text-2xl font-bold text-primary mt-1 tabular-nums">{{ $newOrdersCount }}</p>
    </div>
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Varian Stok Menipis (≤ 5)</p>
        <p class="font-headline text-2xl font-bold text-warning mt-1 tabular-nums">{{ $lowStockVariants->count() }}</p>
    </div>
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Pelanggan Baru (7 Hari)</p>
        <p class="font-headline text-2xl font-bold text-success mt-1 tabular-nums">{{ $newCustomersCount }}</p>
    </div>
</div>

<!-- Grafik Penjualan 30 Hari & Produk Terlaris -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <h2 class="font-title text-lg font-semibold mb-4">Grafik Penjualan 30 Hari Terakhir</h2>
        @php $maxRev = max(1, collect($chartDays)->max('revenue')); @endphp
        <div class="h-44 flex items-end gap-1 pt-4 border-b border-outline-variant pb-1">
            @foreach($chartDays as $day)
                @php $pct = max(4, (int) round(($day['revenue'] / $maxRev) * 100)); @endphp
                <div class="flex-1 h-full flex flex-col justify-end items-center group relative">
                    <div class="w-full rounded-t bg-primary/80 group-hover:bg-accent transition-colors" style="height: {{ $pct }}%" title="{{ $day['label'] }}: {{ \App\Support\Money::rupiah($day['revenue']) }}"></div>
                </div>
            @endforeach
        </div>
        <div class="flex justify-between text-[11px] text-on-surface-variant mt-2">
            <span>{{ $chartDays[0]['label'] ?? '' }}</span>
            <span>15 hari lalu</span>
            <span>Hari ini</span>
        </div>
    </div>

    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-3">
        <h2 class="font-title text-lg font-semibold">Stok Menipis &amp; Produk Terlaris</h2>
        <div class="flex flex-col gap-2">
            @forelse($lowStockVariants as $v)
                <div class="flex justify-between text-sm p-2 rounded bg-surface border border-outline-variant">
                    <span class="truncate">{{ $v->product?->name }} ({{ $v->name }})</span>
                    <span class="text-warning font-semibold shrink-0 ml-2">{{ $v->stock }} sisa</span>
                </div>
            @empty
                <p class="text-sm text-on-surface-variant">Semua stok aman.</p>
            @endforelse
        </div>
        @if($topProducts->isNotEmpty())
            <div class="border-t border-outline-variant pt-3">
                <p class="text-xs text-on-surface-variant mb-2">Produk Terlaris</p>
                @foreach($topProducts as $tp)
                    <div class="flex justify-between text-xs py-1">
                        <span class="truncate">{{ $tp->product_name }}</span>
                        <span class="text-accent shrink-0">{{ $tp->total_qty }} terjual</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Pesanan Terbaru -->
<div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-title text-lg font-semibold">Pesanan Terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-on-surface-variant border-b border-outline-variant">
                <tr>
                    <th class="py-2 pr-4">No. Pesanan</th>
                    <th class="py-2 pr-4">Nama Pembeli</th>
                    <th class="py-2 pr-4">Total</th>
                    <th class="py-2 pr-4">Status</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach($recentOrders as $order)
                    <tr>
                        <td class="py-2.5 pr-4 font-semibold tabular-nums">{{ $order->order_number }}</td>
                        <td class="py-2.5 pr-4">{{ $order->address['penerima'] ?? $order->user?->name ?? 'Tamu' }}</td>
                        <td class="py-2.5 pr-4 tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</td>
                        <td class="py-2.5 pr-4"><span class="px-2 py-0.5 rounded bg-primary-container text-on-primary-container text-xs">{{ $order->statusLabel() }}</span></td>
                        <td class="py-2.5"><a href="{{ route('admin.orders.show', $order) }}" class="text-accent hover:underline">Kelola</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
