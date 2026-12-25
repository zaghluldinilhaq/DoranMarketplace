@extends('layouts.store')

@section('title', 'Reset Password — DoranMarketplace')

@section('content')
<div class="max-w-md w-full mx-auto my-auto px-page-margin py-gutter-xl">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        <h1 class="font-headline text-headline-md text-on-surface">Atur Ulang Kata Sandi</h1>
        <form action="{{ route('password.update') }}" method="POST" class="flex flex-col gap-gutter-md">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input name="email" type="email" value="{{ $email }}" required class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            <input name="password" type="password" required placeholder="Kata Sandi Baru" class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            <input name="password_confirmation" type="password" required placeholder="Ulangi Kata Sandi Baru" class="w-full rounded border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
            <button type="submit" class="w-full py-3 rounded bg-accent text-on-accent font-label text-label-lg">
                Simpan Kata Sandi
            </button>
        </form>
    </div>
</div>
@endsection
