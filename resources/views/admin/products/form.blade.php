@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="font-headline text-2xl font-bold">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>
    <a href="{{ route('admin.products.index') }}" class="text-sm text-primary hover:underline">← Kembali</a>
</div>

<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-5 max-w-4xl">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Kategori</label>
            <select name="category_id" required class="w-full rounded border-outline-variant bg-surface text-sm">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Harga Normal (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Harga Diskon (Rp, opsional)</label>
            <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Berat (gram, 0 untuk digital)</label>
            <input type="number" name="weight_gram" value="{{ old('weight_gram', $product->weight_gram) }}" required class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
        <div class="flex items-center gap-6 pt-5">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded border-outline bg-surface text-primary"> Aktif</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-outline bg-surface text-primary"> Unggulan</label>
        </div>
    </div>

    <div>
        <label class="block text-xs text-on-surface-variant mb-1">Deskripsi Produk</label>
        <textarea name="description" rows="4" class="w-full rounded border-outline-variant bg-surface text-sm">{{ old('description', $product->description) }}</textarea>
    </div>

    @if($product->exists && $product->images->isNotEmpty())
        <div class="border-t border-outline-variant pt-4 flex flex-col gap-2">
            <label class="block text-xs text-on-surface-variant">Foto Saat Ini (centang untuk menghapus)</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach($product->images as $img)
                    <label class="p-2 rounded bg-surface border border-outline-variant flex flex-col gap-2 cursor-pointer">
                        <img src="{{ $img->url }}" alt="" class="w-full h-24 object-cover rounded">
                        <span class="flex items-center gap-1.5 text-xs text-error">
                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="rounded border-outline bg-surface text-error">
                            <span>Hapus foto</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-outline-variant pt-4">
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Upload Foto Produk (bisa banyak)</label>
            <input type="file" name="images[]" multiple accept="image/*" class="text-sm text-on-surface-variant">
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Atau URL Gambar (pisahkan per baris)</label>
            <textarea name="image_urls" rows="2" placeholder="https://..." class="w-full rounded border-outline-variant bg-surface text-sm"></textarea>
        </div>
    </div>

    <!-- Varian & Stok -->
    <div class="border-t border-outline-variant pt-4 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <h2 class="font-title text-base font-semibold">Varian, SKU &amp; Stok</h2>
            <button type="button" id="add-variant-btn" class="px-3 py-1.5 rounded border border-primary text-primary text-xs font-semibold">+ Tambah Varian</button>
        </div>
        <div id="variants-wrapper" class="flex flex-col gap-2">
            @php
                $variants = old('variants', $product->variants->isNotEmpty()
                    ? $product->variants->toArray()
                    : [['id' => '', 'name' => 'Standard', 'sku' => 'SKU-'.rand(1000,9999), 'price' => 0, 'stock' => 10]]);
            @endphp
            @foreach($variants as $i => $v)
                <div class="variant-row grid grid-cols-2 sm:grid-cols-5 gap-2 p-2 rounded bg-surface border border-outline-variant items-center">
                    <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $v['id'] ?? '' }}">
                    <input type="text" name="variants[{{ $i }}][name]" value="{{ $v['name'] ?? '' }}" placeholder="Nama Varian" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                    <input type="text" name="variants[{{ $i }}][sku]" value="{{ $v['sku'] ?? '' }}" placeholder="SKU" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                    <input type="number" name="variants[{{ $i }}][price]" value="{{ $v['price'] ?? 0 }}" placeholder="Harga" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                    <input type="number" name="variants[{{ $i }}][stock]" value="{{ $v['stock'] ?? 0 }}" placeholder="Stok" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                    <button type="button" class="remove-variant-btn px-2 py-2 rounded border border-error/50 text-error text-xs hover:bg-error-container">Hapus</button>
                </div>
            @endforeach
        </div>
    </div>

    <button type="submit" class="self-start px-6 py-3 rounded bg-accent text-on-accent font-semibold text-sm">Simpan Produk</button>
</form>

<script>
    (function () {
        let idx = {{ count($variants) }};
        const wrap = document.getElementById('variants-wrapper');

        wrap.addEventListener('click', (e) => {
            const btn = e.target.closest('.remove-variant-btn');
            if (!btn) return;
            if (wrap.querySelectorAll('.variant-row').length <= 1) {
                alert('Minimal harus ada 1 varian produk.');
                return;
            }
            btn.closest('.variant-row').remove();
        });

        document.getElementById('add-variant-btn').addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'variant-row grid grid-cols-2 sm:grid-cols-5 gap-2 p-2 rounded bg-surface border border-outline-variant items-center';
            row.innerHTML = `
                <input type="text" name="variants[${idx}][name]" placeholder="Nama Varian" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                <input type="text" name="variants[${idx}][sku]" placeholder="SKU" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                <input type="number" name="variants[${idx}][price]" placeholder="Harga" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                <input type="number" name="variants[${idx}][stock]" placeholder="Stok" required class="rounded border-outline-variant bg-surface-container-low text-sm">
                <button type="button" class="remove-variant-btn px-2 py-2 rounded border border-error/50 text-error text-xs hover:bg-error-container">Hapus</button>
            `;
            wrap.appendChild(row);
            idx++;
        });
    })();
</script>
@endsection
