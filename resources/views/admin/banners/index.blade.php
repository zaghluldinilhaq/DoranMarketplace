@extends('layouts.admin')

@section('title', 'Kelola Banner Slider')

@section('content')
<h1 class="font-headline text-2xl font-bold">Kelola Banner Slider Beranda</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-4 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-3">
        @csrf
        <h2 class="font-title text-base font-semibold">Tambah Banner</h2>
        <input type="text" name="title" required placeholder="Judul Banner" class="rounded border-outline-variant bg-surface text-sm">
        <input type="text" name="subtitle" placeholder="Subjudul" class="rounded border-outline-variant bg-surface text-sm">
        <input type="text" name="badge_text" placeholder="Badge (mis. Winter Game Sale)" class="rounded border-outline-variant bg-surface text-sm">
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Upload Gambar Banner</label>
            <input type="file" name="image_file" accept="image/*" class="text-xs text-on-surface-variant w-full">
        </div>
        <input type="text" name="image" placeholder="Atau URL / Path Gambar Banner" class="rounded border-outline-variant bg-surface text-sm">
        <input type="text" name="link" placeholder="Tautan tujuan (mis. /katalog?promo=1)" class="rounded border-outline-variant bg-surface text-sm">
        <input type="number" name="sort_order" value="1" required class="rounded border-outline-variant bg-surface text-sm">
        <button type="submit" class="px-4 py-2 rounded bg-accent text-on-accent font-semibold text-sm">Simpan Banner</button>
    </form>

    <div class="lg:col-span-2 flex flex-col gap-3">
        @foreach($banners as $banner)
            <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-3">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $banner->image_url }}" alt="" class="w-20 h-12 rounded object-cover shrink-0">
                        <div class="min-w-0">
                            <p class="font-semibold truncate">{{ $banner->title }}</p>
                            <p class="text-xs text-on-surface-variant truncate">{{ $banner->link }} • Urutan {{ $banner->sort_order }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-2.5 py-1 rounded text-xs {{ $banner->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface border border-outline-variant' }}">
                                {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Hapus banner ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-error text-sm hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>

                <details class="border-t border-outline-variant/60 pt-2">
                    <summary class="cursor-pointer text-xs text-primary hover:underline list-none">Edit Banner</summary>
                    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @csrf @method('PUT')
                        <input type="text" name="title" value="{{ $banner->title }}" required placeholder="Judul Banner" class="rounded border-outline-variant bg-surface text-xs">
                        <input type="text" name="badge_text" value="{{ $banner->badge_text }}" placeholder="Badge" class="rounded border-outline-variant bg-surface text-xs">
                        <input type="text" name="subtitle" value="{{ $banner->subtitle }}" placeholder="Subjudul" class="sm:col-span-2 rounded border-outline-variant bg-surface text-xs">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] text-on-surface-variant mb-1">Ganti dengan Upload Gambar Baru (opsional)</label>
                            <input type="file" name="image_file" accept="image/*" class="text-xs text-on-surface-variant w-full">
                        </div>
                        <input type="text" name="image" value="{{ str_starts_with($banner->image, 'data:') ? '' : $banner->image }}" placeholder="Atau URL / Path Gambar Banner" class="sm:col-span-2 rounded border-outline-variant bg-surface text-xs">
                        <input type="text" name="link" value="{{ $banner->link }}" placeholder="Tautan tujuan" class="rounded border-outline-variant bg-surface text-xs">
                        <input type="number" name="sort_order" value="{{ $banner->sort_order }}" required class="rounded border-outline-variant bg-surface text-xs">
                        <button type="submit" class="sm:col-span-2 justify-self-start px-4 py-1.5 rounded bg-primary text-on-primary text-xs font-semibold">Simpan Perubahan</button>
                    </form>
                </details>
            </div>
        @endforeach
    </div>
</div>
@endsection
