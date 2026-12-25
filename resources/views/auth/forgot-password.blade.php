@extends('layouts.store')

@section('title', 'Lupa Password — DoranMarketplace')

@section('content')
<div class="max-w-md w-full mx-auto my-auto px-page-margin py-gutter-xl">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        <h1 class="font-headline text-headline-md text-on-surface">Lupa Kata Sandi</h1>
        <p class="text-body-sm text-on-surface-variant">Masukkan email terdaftar untuk membuat token reset password.</p>
        <form action="{{ route('password.email') }}" method="POST" class="flex flex-col gap-gutter-md">
            @csrf
            <input name="email" type="email" required placeholder="Email Anda" class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            <button type="submit" class="w-full py-3 rounded bg-primary text-on-primary font-label text-label-lg">
                Kirim Link Reset
            </button>
        </form>
    </div>
</div>
@endsection
