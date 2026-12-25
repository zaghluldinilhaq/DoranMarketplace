@extends('layouts.store')

@section('title', 'Akun Saya — DoranMarketplace')

@section('content')
<div class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-outline-variant pb-gutter-md">
        <div>
            <h1 class="font-headline text-headline-lg text-on-surface">Halo, {{ $user->name }}</h1>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $user->email }} • {{ $user->phone ?? '-' }}</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 rounded border border-error text-error font-label text-label-md hover:bg-error-container">
                Keluar
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start">
        <!-- Profil & Alamat -->
        <div class="lg:col-span-1 flex flex-col gap-gutter-lg">
            <section class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-md text-on-surface">Profil Akun</h2>
                <form action="{{ route('account.profile.update') }}" method="POST" class="flex flex-col gap-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-label-sm text-on-surface-variant mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface">
                    </div>
                    <div>
                        <label class="block text-label-sm text-on-surface-variant mb-1">WhatsApp / HP</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" required class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface">
                    </div>
                    <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Simpan Profil</button>
                </form>
            </section>

            <section class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-md text-on-surface">Daftar Alamat</h2>
                @foreach($addresses as $addr)
                    <div class="p-3 rounded bg-surface border border-outline-variant text-body-sm flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-on-surface">{{ $addr->penerima }}</span>
                            @if($addr->is_default)
                                <span class="px-2 py-0.5 rounded bg-primary-container text-on-primary-container text-label-sm">Utama</span>
                            @endif
                        </div>
                        <p class="text-on-surface-variant">{{ $addr->alamat_lengkap }}, {{ $addr->kota }}, {{ $addr->provinsi }} {{ $addr->kode_pos }}</p>
                        <div class="flex gap-3 pt-1">
                            @unless($addr->is_default)
                                <form action="{{ route('account.addresses.default', $addr) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-label-sm text-primary hover:underline">Jadikan Utama</button>
                                </form>
                            @endunless
                            <form action="{{ route('account.addresses.destroy', $addr) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-label-sm text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <details class="border-t border-outline-variant pt-3">
                    <summary class="cursor-pointer font-label text-label-md text-primary">+ Tambah Alamat Baru</summary>
                    <form action="{{ route('account.addresses.store') }}" method="POST" class="flex flex-col gap-2 pt-3">
                        @csrf
                        <input name="penerima" placeholder="Nama Penerima" required class="rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <input name="phone" placeholder="No. HP" required class="rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <input name="provinsi" placeholder="Provinsi" required class="rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <input name="kota" placeholder="Kota / Kabupaten" required class="rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <input name="kecamatan" placeholder="Kecamatan" required class="rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <input name="kode_pos" placeholder="Kode Pos" required class="rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <textarea name="alamat_lengkap" rows="2" placeholder="Alamat Lengkap" required class="rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary"></textarea>
                        <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md">Simpan Alamat</button>
                    </form>
                </details>
            </section>
        </div>

        <!-- Riwayat Pesanan, Wishlist & Notifikasi -->
        <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
            <section class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-lg text-on-surface">Riwayat &amp; Pelacakan Pesanan</h2>
                @forelse($orders as $order)
                    <div class="p-4 rounded bg-surface border border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-title text-title-md text-on-surface tabular-nums">{{ $order->order_number }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                                    {{ $order->statusLabel() }}
                                </span>
                            </div>
                            <p class="text-body-sm text-on-surface-variant mt-1">
                                {{ $order->created_at->format('d M Y H:i') }} • {{ $order->items->count() }} item
                                @if($order->shipment?->tracking_number)
                                    • Resi: <strong class="text-accent">{{ $order->shipment->tracking_number }}</strong>
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-label text-label-lg text-on-surface tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</span>
                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="px-4 py-2 rounded border border-primary text-primary font-label text-label-sm hover:bg-primary-container">
                                Detail / Lacak
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-body-sm text-on-surface-variant">Anda belum memiliki riwayat pesanan.</p>
                @endforelse
            </section>

            <section class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-lg text-on-surface">Wishlist Saya</h2>
                @if($wishlists->isEmpty())
                    <p class="text-body-sm text-on-surface-variant">Belum ada produk di wishlist.</p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-gutter-md">
                        @foreach($wishlists as $wish)
                            @if($wish->product)
                                <x-product-card :product="$wish->product" />
                            @endif
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="p-gutter-md rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-sm">
                <h2 class="font-title text-title-md text-on-surface">Log Notifikasi (Email &amp; WhatsApp)</h2>
                @forelse($notifications as $notif)
                    <div class="p-3 rounded bg-surface border border-outline-variant text-body-sm">
                        <div class="flex justify-between text-label-sm text-on-surface-variant mb-1">
                            <span class="uppercase text-accent font-semibold">{{ $notif->channel }} → {{ $notif->recipient }}</span>
                            <span>{{ $notif->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <p class="font-semibold text-on-surface">{{ $notif->title }}</p>
                        <p class="text-on-surface-variant">{{ $notif->message }}</p>
                    </div>
                @empty
                    <p class="text-body-sm text-on-surface-variant">Belum ada notifikasi pesanan.</p>
                @endforelse
            </section>
        </div>
    </div>
</div>
@endsection
