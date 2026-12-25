@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
<h1 class="font-headline text-2xl font-bold">Data Pelanggan</h1>

<div class="rounded-lg bg-surface-container-low border border-outline-variant overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-on-surface-variant border-b border-outline-variant">
            <tr>
                <th class="p-3">Nama</th>
                <th class="p-3">Email</th>
                <th class="p-3">No. HP</th>
                <th class="p-3">Total Pesanan</th>
                <th class="p-3">Total Belanja</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/50">
            @foreach($customers as $cust)
                <tr>
                    <td class="p-3 font-semibold">{{ $cust->name }}</td>
                    <td class="p-3 text-on-surface-variant">{{ $cust->email }}</td>
                    <td class="p-3">{{ $cust->phone ?? '-' }}</td>
                    <td class="p-3 tabular-nums">{{ $cust->orders_count }}</td>
                    <td class="p-3 tabular-nums text-accent">{{ \App\Support\Money::rupiah($cust->orders_sum_total ?? 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $customers->links() }}
@endsection
