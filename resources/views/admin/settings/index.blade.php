@extends('layouts.admin')

@section('title', 'Pengaturan Toko')

@section('content')
<h1 class="font-headline text-2xl font-bold">Pengaturan Toko</h1>

<form action="{{ route('admin.settings.update') }}" method="POST" class="p-6 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-4 max-w-2xl">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-xs text-on-surface-variant mb-1">Nama Toko</label>
        <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'DoranMarketplace' }}" required class="w-full rounded border-outline-variant bg-surface text-sm">
    </div>
    <div>
        <label class="block text-xs text-on-surface-variant mb-1">Tagline Toko</label>
        <textarea name="store_tagline" rows="2" required class="w-full rounded border-outline-variant bg-surface text-sm">{{ $settings['store_tagline'] ?? '' }}</textarea>
    </div>
    <div>
        <label class="block text-xs text-on-surface-variant mb-1">Alamat Gudang / Toko</label>
        <input type="text" name="store_address" value="{{ $settings['store_address'] ?? '' }}" required class="w-full rounded border-outline-variant bg-surface text-sm">
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">WhatsApp Admin</label>
            <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] ?? '' }}" required class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Email Kontak</label>
            <input type="email" name="email" value="{{ $settings['email'] ?? '' }}" required class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Instagram URL</label>
            <input type="text" name="instagram" value="{{ $settings['instagram'] ?? '' }}" class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">Discord URL</label>
            <input type="text" name="discord" value="{{ $settings['discord'] ?? '' }}" class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
        <div>
            <label class="block text-xs text-on-surface-variant mb-1">YouTube URL</label>
            <input type="text" name="youtube" value="{{ $settings['youtube'] ?? '' }}" class="w-full rounded border-outline-variant bg-surface text-sm">
        </div>
    </div>

    <button type="submit" class="self-start px-6 py-2.5 rounded bg-accent text-on-accent font-semibold text-sm">Simpan Pengaturan</button>
</form>
@endsection
