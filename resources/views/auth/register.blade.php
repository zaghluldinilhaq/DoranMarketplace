@extends('layouts.store')

@section('title', 'Daftar Akun — DoranMarketplace')

@section('content')
<div class="max-w-md w-full mx-auto my-auto px-page-margin py-gutter-xl">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        <h1 class="font-headline text-headline-md text-on-surface">Buat Akun DoranMarketplace</h1>
        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-gutter-md">
            @csrf
            <div>
                <label class="block font-label text-label-sm text-on-surface-variant mb-1">Nama Lengkap</label>
                <input name="name" type="text" value="{{ old('name') }}" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="block font-label text-label-sm text-on-surface-variant mb-1">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="block font-label text-label-sm text-on-surface-variant mb-1">Nomor WhatsApp / HP</label>
                <input name="phone" type="text" value="{{ old('phone') }}" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="block font-label text-label-sm text-on-surface-variant mb-1">Kata Sandi (min. 8 karakter)</label>
                <input name="password" type="password" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="block font-label text-label-sm text-on-surface-variant mb-1">Konfirmasi Kata Sandi</label>
                <input name="password_confirmation" type="password" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <button type="submit" class="w-full py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90">
                Daftar Sekarang
            </button>
        </form>
        <p class="text-body-sm text-on-surface-variant">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Masuk di sini</a></p>
    </div>
</div>
@endsection
