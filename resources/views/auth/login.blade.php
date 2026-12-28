@extends('layouts.store')

@section('title', 'Masuk — DoranMarketplace')

@section('content')
<div class="max-w-md w-full mx-auto my-auto px-page-margin py-gutter-xl">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        <div class="flex items-center gap-3">
            <img src="{{ asset('DoranMarketplace%20logo.png') }}" alt="DoranMarketplace" class="w-12 h-12 rounded-lg object-cover border border-outline-variant/60 shrink-0">
            <div>
                <h1 class="font-headline text-headline-md text-on-surface">Masuk ke DoranMarketplace</h1>
                <p class="font-body text-body-sm text-on-surface-variant">Kelola pesanan, alamat pengiriman, dan wishlist Anda.</p>
            </div>
        </div>

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-gutter-md">
            @csrf
            <div>
                <label for="email" class="block font-label text-label-sm text-on-surface-variant mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label for="password" class="block font-label text-label-sm text-on-surface-variant mb-1">Kata Sandi</label>
                <input id="password" name="password" type="password" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            </div>
            <div class="flex items-center justify-between text-body-sm">
                <label class="flex items-center gap-2 text-on-surface-variant">
                    <input type="checkbox" name="remember" class="rounded border-outline bg-surface text-primary">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-primary hover:underline">Lupa password?</a>
            </div>
            <button type="submit" class="w-full py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90">
                Masuk
            </button>
        </form>

        <div class="border-t border-outline-variant pt-3 text-body-sm text-on-surface-variant flex flex-col gap-2">
            <p>Belum punya akun? <a href="{{ route('register') }}" class="text-primary font-semibold hover:underline">Daftar sekarang</a></p>
            <div class="p-2.5 rounded bg-surface border border-outline-variant text-label-sm">
                <p class="text-on-surface font-semibold">Akun Demo (setelah seeding):</p>
                <p>Pembeli: <code class="text-accent">reza@doranmarketplace.id</code> / <code>Pembeli123!</code></p>
                <p>Admin: <code class="text-accent">admin@doranmarketplace.id</code> / <code>AdminDoranMarketplace123!</code></p>
            </div>
        </div>
    </div>
</div>
@endsection
