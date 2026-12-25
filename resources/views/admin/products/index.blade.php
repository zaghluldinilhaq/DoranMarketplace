@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="font-headline text-2xl font-bold">Kelola Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded bg-accent text-on-accent font-semibold text-sm">+ Tambah Produk</a>
</div>

<form method="GET" class="flex gap-2 max-w-md">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="flex-1 rounded border-outline-variant bg-surface-container-low text-sm">
    <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary text-sm font-semibold">Cari</button>
</form>

<div class="rounded-lg bg-surface-container-low border border-outline-variant overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-on-surface-variant border-b border-outline-variant">
            <tr>
                <th class="p-3">Produk</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Harga</th>
                <th class="p-3">Stok Total</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/50">
            @foreach($products as $product)
                <tr>
                    <td class="p-3 flex items-center gap-3">
                        <img src="{{ $product->primary_image_url }}" alt="" class="w-10 h-10 rounded object-cover">
                        <div>
                            <p class="font-semibold">{{ $product->name }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $product->variants->count() }} varian</p>
                        </div>
                    </td>
                    <td class="p-3">{{ $product->category?->name ?? '-' }}</td>
                    <td class="p-3 tabular-nums">{{ \App\Support\Money::rupiah($product->effective_price) }}</td>
                    <td class="p-3 tabular-nums">{{ $product->total_stock }}</td>
                    <td class="p-3">
                        <span class="px-2 py-0.5 rounded text-xs {{ $product->is_active ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-primary hover:underline">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $products->links() }}
@endsection
