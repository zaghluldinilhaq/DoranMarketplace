@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<h1 class="font-headline text-2xl font-bold">Kelola Kategori &amp; Sub-Kategori</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="p-4 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-3">
        @csrf
        <h2 class="font-title text-base font-semibold">Tambah Kategori</h2>
        <input type="text" name="name" required placeholder="Nama Kategori" class="rounded border-outline-variant bg-surface text-sm">
        <select name="parent_id" class="rounded border-outline-variant bg-surface text-sm">
            <option value="">-- Kategori Utama (Tanpa Induk) --</option>
            @foreach($parentCategories as $pc)
                <option value="{{ $pc->id }}">{{ $pc->name }}</option>
            @endforeach
        </select>
        <input type="text" name="icon" placeholder="Nama ikon Material (mis. sports_esports)" class="rounded border-outline-variant bg-surface text-sm">
        <button type="submit" class="px-4 py-2 rounded bg-accent text-on-accent font-semibold text-sm">Simpan Kategori</button>
    </form>

    <div class="lg:col-span-2 rounded-lg bg-surface-container-low border border-outline-variant overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-on-surface-variant border-b border-outline-variant">
                <tr>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Induk</th>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach($categories as $cat)
                    <tr>
                        <td class="p-3 font-semibold">{{ $cat->name }}</td>
                        <td class="p-3 text-on-surface-variant">{{ $cat->parent?->name ?? '-' }}</td>
                        <td class="p-3 tabular-nums">{{ $cat->products_count }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <details class="relative">
                                    <summary class="cursor-pointer text-primary hover:underline list-none">Edit</summary>
                                    <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="mt-2 p-3 rounded bg-surface border border-outline-variant flex flex-col gap-2 min-w-[220px]">
                                        @csrf @method('PUT')
                                        <input type="text" name="name" value="{{ $cat->name }}" required placeholder="Nama Kategori" class="rounded border-outline-variant bg-surface-container-low text-xs">
                                        <select name="parent_id" class="rounded border-outline-variant bg-surface-container-low text-xs">
                                            <option value="">-- Kategori Utama --</option>
                                            @foreach($parentCategories as $pc)
                                                @if($pc->id !== $cat->id)
                                                    <option value="{{ $pc->id }}" @selected($cat->parent_id === $pc->id)>{{ $pc->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <input type="text" name="icon" value="{{ $cat->icon }}" placeholder="Ikon Material" class="rounded border-outline-variant bg-surface-container-low text-xs">
                                        <button type="submit" class="px-3 py-1.5 rounded bg-primary text-on-primary text-xs font-semibold">Simpan</button>
                                    </form>
                                </details>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori?');">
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
</div>
@endsection
