@extends('layouts.store')

@section('title', 'Checkout — DoranMarketplace')

@section('content')
<div class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="border-b border-outline-variant pb-gutter-md">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-surface-variant mb-1">
            <a href="{{ route('cart.index') }}" class="hover:text-primary">Keranjang</a>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            <span class="text-on-surface font-medium">Checkout</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">Checkout Pesanan</h1>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start">
        @csrf

        <!-- 1 Halaman, 3 Bagian (Sesuai Wireframe Modul Bagian 5.3) -->
        <div class="lg:col-span-2 flex flex-col gap-gutter-lg">

            <!-- Bagian 1: Alamat Pengiriman -->
            <section class="p-gutter-md md:p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between border-b border-outline-variant pb-3">
                    <h2 class="font-title text-title-lg text-on-surface">1. Alamat Pengiriman</h2>
                    @guest
                        <span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Checkout Tamu</span>
                    @endguest
                </div>

                @if($addresses->isNotEmpty())
                    <div class="flex flex-col gap-2">
                        @foreach($addresses as $idx => $addr)
                            <label class="flex items-start gap-3 p-3 rounded border border-outline-variant bg-surface cursor-pointer hover:border-primary">
                                <input type="radio" name="address_id" value="{{ $addr->id }}" @checked(old('address_id', $addresses->first()->id) == $addr->id) class="mt-1 text-primary focus:ring-primary address-radio">
                                <div class="text-body-sm">
                                    <div class="font-semibold text-on-surface">
                                        {{ $addr->penerima }} ({{ $addr->phone }})
                                        @if($addr->is_default)
                                            <span class="ml-2 px-2 py-0.5 rounded bg-primary-container text-on-primary-container text-label-sm">Utama</span>
                                        @endif
                                    </div>
                                    <div class="text-on-surface-variant">{{ $addr->alamat_lengkap }}, {{ $addr->kecamatan }}, {{ $addr->kota }}, {{ $addr->provinsi }} {{ $addr->kode_pos }}</div>
                                </div>
                            </label>
                        @endforeach

                        <label class="flex items-center gap-3 p-3 rounded border border-outline-variant bg-surface cursor-pointer hover:border-primary">
                            <input type="radio" name="address_id" value="new" @checked(old('address_id') === 'new') class="text-primary focus:ring-primary address-radio">
                            <span class="font-label text-label-md text-primary">+ Gunakan alamat pengiriman baru</span>
                        </label>
                    </div>
                @endif

                <div id="new-address-fields" class="{{ $addresses->isNotEmpty() && old('address_id') !== 'new' ? 'hidden' : '' }} grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <div>
                        <label for="penerima" class="block font-label text-label-sm text-on-surface-variant mb-1">Nama Penerima</label>
                        <input id="penerima" name="penerima" type="text" value="{{ old('penerima', auth()->user()?->name) }}" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label for="email" class="block font-label text-label-sm text-on-surface-variant mb-1">Email (untuk notifikasi &amp; kode digital)</label>
                        <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label for="phone" class="block font-label text-label-sm text-on-surface-variant mb-1">Nomor WhatsApp / HP</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', auth()->user()?->phone) }}" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label for="provinsi" class="block font-label text-label-sm text-on-surface-variant mb-1">Provinsi</label>
                        <input id="provinsi" name="provinsi" type="text" value="{{ old('provinsi', 'DKI Jakarta') }}" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label for="kota" class="block font-label text-label-sm text-on-surface-variant mb-1">Kota / Kabupaten</label>
                        <input id="kota" name="kota" type="text" value="{{ old('kota', 'Jakarta Selatan') }}" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="kecamatan" class="block font-label text-label-sm text-on-surface-variant mb-1">Kecamatan</label>
                            <input id="kecamatan" name="kecamatan" type="text" value="{{ old('kecamatan', 'Kebayoran Baru') }}" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label for="kode_pos" class="block font-label text-label-sm text-on-surface-variant mb-1">Kode Pos</label>
                            <input id="kode_pos" name="kode_pos" type="text" value="{{ old('kode_pos', '12190') }}" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="alamat_lengkap" class="block font-label text-label-sm text-on-surface-variant mb-1">Alamat Lengkap</label>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="2" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">{{ old('alamat_lengkap') }}</textarea>
                    </div>
                    @auth
                        <label class="sm:col-span-2 flex items-center gap-2 text-body-sm text-on-surface-variant cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" checked class="rounded border-outline bg-surface text-primary focus:ring-primary">
                            <span>Simpan alamat ini ke akun saya</span>
                        </label>
                    @endauth
                </div>
            </section>

            <!-- Bagian 2: Kurir & Ongkos Kirim -->
            <section class="p-gutter-md md:p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-lg text-on-surface border-b border-outline-variant pb-3">2. Kurir &amp; Ongkos Kirim</h2>
                <div class="flex flex-col gap-2">
                    @php $firstCourier = array_key_first($couriers); @endphp
                    @foreach($couriers as $code => $opt)
                        <label class="flex items-center justify-between gap-3 p-3 rounded border border-outline-variant bg-surface cursor-pointer hover:border-primary">
                            <span class="flex items-center gap-3">
                                <input type="radio" name="courier" value="{{ $code }}" data-cost="{{ $opt['cost'] }}" @checked(old('courier', $firstCourier) === $code) class="courier-radio text-primary focus:ring-primary">
                                <span>
                                    <span class="block font-label text-label-md text-on-surface">{{ $opt['courier'] }} — {{ $opt['service'] }}</span>
                                    <span class="block font-body text-body-sm text-on-surface-variant">Estimasi: {{ $opt['eta'] }}</span>
                                </span>
                            </span>
                            <span class="font-label text-label-md text-accent tabular-nums">
                                {{ $opt['cost'] === 0 ? 'Gratis' : \App\Support\Money::rupiah($opt['cost']) }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            <!-- Bagian 3: Metode Pembayaran -->
            <section class="p-gutter-md md:p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-lg text-on-surface border-b border-outline-variant pb-3">3. Metode Pembayaran</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                    @php $firstPay = array_key_first($paymentMethods); @endphp
                    @foreach($paymentMethods as $code => $pm)
                        <label class="flex items-start gap-3 p-3 rounded border border-outline-variant bg-surface cursor-pointer hover:border-primary">
                            <input type="radio" name="payment_method" value="{{ $code }}" @checked(old('payment_method', $firstPay) === $code) class="mt-1 text-primary focus:ring-primary">
                            <span>
                                <span class="block font-label text-label-md text-on-surface">{{ $pm['label'] }}</span>
                                <span class="block font-body text-body-sm text-on-surface-variant">{{ $pm['description'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>

                <div>
                    <label for="note" class="block font-label text-label-sm text-on-surface-variant mb-1">Catatan untuk Penjual (opsional)</label>
                    <input id="note" name="note" type="text" value="{{ old('note') }}" placeholder="Contoh: Tolong kirim key ke email segera ya" class="w-full rounded border-outline-variant bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                </div>
            </section>
        </div>

        <!-- Ringkasan Pesanan -->
        <aside class="lg:col-span-1 bg-surface-container-low border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md sticky top-28">
            <h2 class="font-title text-title-lg text-on-surface border-b border-outline-variant pb-3">Ringkasan Pesanan</h2>

            <div class="flex flex-col gap-2 max-h-60 overflow-y-auto">
                @foreach($summary['items'] as $item)
                    <div class="flex justify-between gap-2 text-body-sm">
                        <span class="text-on-surface-variant">{{ $item->product?->name }} ({{ $item->variant?->name }}) × {{ $item->qty }}</span>
                        <span class="text-on-surface tabular-nums shrink-0">{{ \App\Support\Money::rupiah($item->line_total) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-outline-variant pt-3 flex flex-col gap-2 text-body-sm">
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Subtotal</span>
                    <span class="tabular-nums">{{ \App\Support\Money::rupiah($summary['subtotal']) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Ongkos Kirim</span>
                    <span id="checkout-shipping" class="tabular-nums">{{ \App\Support\Money::rupiah($couriers[$firstCourier]['cost'] ?? 0) }}</span>
                </div>
                @if($summary['discount'] > 0)
                    <div class="flex justify-between text-success">
                        <span>Diskon Voucher</span>
                        <span class="tabular-nums">-{{ \App\Support\Money::rupiah($summary['discount']) }}</span>
                    </div>
                @endif
            </div>

            <div class="border-t border-outline-variant pt-3 flex justify-between items-baseline">
                <span class="font-title text-title-md text-on-surface">Total Bayar</span>
                <span id="checkout-total" class="font-headline text-headline-md text-accent tabular-nums">
                    {{ \App\Support\Money::rupiah(max(0, $summary['subtotal'] + ($couriers[$firstCourier]['cost'] ?? 0) - $summary['discount'])) }}
                </span>
            </div>

            <button type="submit" class="w-full py-3.5 px-gutter-lg rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-opacity">
                BUAT PESANAN
            </button>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const subtotal = {{ (int) $summary['subtotal'] }};
        const discount = {{ (int) $summary['discount'] }};
        const shipEl = document.getElementById('checkout-shipping');
        const totalEl = document.getElementById('checkout-total');
        const formatRp = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, n));

        document.querySelectorAll('.courier-radio').forEach((radio) => {
            radio.addEventListener('change', () => {
                const cost = Number(radio.getAttribute('data-cost') || 0);
                shipEl.textContent = cost === 0 ? 'Gratis' : formatRp(cost);
                totalEl.textContent = formatRp(subtotal + cost - discount);
            });
        });

        const newAddrFields = document.getElementById('new-address-fields');
        document.querySelectorAll('.address-radio').forEach((r) => {
            r.addEventListener('change', () => {
                if (newAddrFields) {
                    newAddrFields.classList.toggle('hidden', r.value !== 'new');
                }
            });
        });
    })();
</script>
@endpush
