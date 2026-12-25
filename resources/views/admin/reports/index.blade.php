@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="font-headline text-2xl font-bold">Laporan Penjualan</h1>
    <a href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}" class="px-4 py-2 rounded bg-accent text-on-accent text-sm font-semibold">
        Ekspor CSV / Excel
    </a>
</div>

<form method="GET" class="flex flex-wrap items-end gap-3 p-4 rounded-lg bg-surface-container-low border border-outline-variant">
    <div>
        <label class="block text-xs text-on-surface-variant mb-1">Dari Tanggal</label>
        <input type="date" name="from" value="{{ $from }}" class="rounded border-outline-variant bg-surface text-sm">
    </div>
    <div>
        <label class="block text-xs text-on-surface-variant mb-1">Sampai Tanggal</label>
        <input type="date" name="to" value="{{ $to }}" class="rounded border-outline-variant bg-surface text-sm">
    </div>
    <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary text-sm font-semibold">Tampilkan</button>
</form>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Total Transaksi</p>
        <p class="font-headline text-2xl font-bold text-on-surface mt-1 tabular-nums">{{ $summary['total_orders'] }}</p>
    </div>
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Total Omzet</p>
        <p class="font-headline text-2xl font-bold text-accent mt-1 tabular-nums">{{ \App\Support\Money::rupiah($summary['total_revenue']) }}</p>
    </div>
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Total Diskon</p>
        <p class="font-headline text-2xl font-bold text-warning mt-1 tabular-nums">{{ \App\Support\Money::rupiah($summary['total_discount']) }}</p>
    </div>
    <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant">
        <p class="text-xs text-on-surface-variant">Total Ongkir</p>
        <p class="font-headline text-2xl font-bold text-primary mt-1 tabular-nums">{{ \App\Support\Money::rupiah($summary['total_shipping']) }}</p>
    </div>
</div>

<div class="rounded-lg bg-surface-container-low border border-outline-variant overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-on-surface-variant border-b border-outline-variant">
            <tr><th class="p-3">Tanggal</th><th class="p-3">Jumlah Transaksi</th><th class="p-3">Omzet Harian</th></tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/50">
            @foreach($daily as $row)
                <tr>
                    <td class="p-3">{{ $row->tanggal }}</td>
                    <td class="p-3 tabular-nums">{{ $row->transaksi }}</td>
                    <td class="p-3 tabular-nums text-accent">{{ \App\Support\Money::rupiah($row->omzet) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
