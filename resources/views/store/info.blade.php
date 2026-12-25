@extends('layouts.store')

@section('title', strtoupper($page).' — DoranMarketplace')

@section('content')
<div class="max-w-4xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        @if($page === 'tentang')
            <h1 class="font-headline text-headline-lg text-on-surface">Tentang {{ $settings['store_name'] ?? 'DoranMarketplace' }}</h1>
            <p class="font-body text-body-md text-on-surface-variant">{{ $settings['store_tagline'] ?? 'Toko game digital dan konsol modern Indonesia.' }}</p>
            <p class="font-body text-body-md text-on-surface-variant">Kami menyediakan game PS5 fisik &amp; digital, PC Steam key resmi, konsol Nintendo Switch, voucher top-up instan 24 jam, serta perangkat gaming bergaransi resmi.</p>
        @elseif($page === 'kontak')
            <h1 class="font-headline text-headline-lg text-on-surface">Hubungi Kami</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md text-body-md">
                <div class="p-4 rounded bg-surface border border-outline-variant">
                    <p class="font-title text-title-md text-on-surface">WhatsApp Layanan Pelanggan</p>
                    <p class="text-primary mt-1">{{ $settings['whatsapp'] ?? '+62 812-3456-7890' }}</p>
                </div>
                <div class="p-4 rounded bg-surface border border-outline-variant">
                    <p class="font-title text-title-md text-on-surface">Email &amp; Gudang</p>
                    <p class="text-on-surface-variant mt-1">{{ $settings['email'] ?? 'support@doranmarketplace.id' }}</p>
                    <p class="text-on-surface-variant">{{ $settings['store_address'] ?? 'Jl. Senopati No. 88, Jakarta Selatan' }}</p>
                </div>
            </div>
        @elseif($page === 'kebijakan')
            <h1 class="font-headline text-headline-lg text-on-surface">Kebijakan Privasi, Garansi &amp; Retur</h1>
            <ul class="list-disc list-inside space-y-2 text-body-md text-on-surface-variant">
                <li>Garansi tukar unit 14 hari untuk kaset/konsol fisik yang mengalami cacat pabrik (sertakan video unboxing).</li>
                <li>Kode voucher dan Steam key digital yang sudah dikirim dan diaktifkan tidak dapat dikembalikan, kecuali terbukti kode invalid sebelum aktivasi.</li>
                <li>Pesanan yang melewati batas waktu bayar 24 jam otomatis dibatalkan dan stok dikembalikan.</li>
                <li>Pengajuan retur dapat dilakukan langsung melalui halaman Detail Pesanan di menu Akun Saya.</li>
            </ul>
        @else
            <h1 class="font-headline text-headline-lg text-on-surface">Pertanyaan yang Sering Diajukan (FAQ)</h1>
            <div class="flex flex-col gap-3">
                <details open class="p-4 rounded bg-surface border border-outline-variant">
                    <summary class="font-title text-title-md text-on-surface cursor-pointer">Berapa lama pengiriman kode digital / Steam Wallet?</summary>
                    <p class="text-body-sm text-on-surface-variant mt-2">Pengiriman produk digital diproses otomatis dalam hitungan detik setelah pembayaran berhasil diverifikasi.</p>
                </details>
                <details class="p-4 rounded bg-surface border border-outline-variant">
                    <summary class="font-title text-title-md text-on-surface cursor-pointer">Apakah bisa checkout tanpa membuat akun?</summary>
                    <p class="text-body-sm text-on-surface-variant mt-2">Ya, DoranMarketplace mendukung checkout sebagai tamu maupun akun terdaftar.</p>
                </details>
                <details class="p-4 rounded bg-surface border border-outline-variant">
                    <summary class="font-title text-title-md text-on-surface cursor-pointer">Bagaimana cara menggunakan kode voucher?</summary>
                    <p class="text-body-sm text-on-surface-variant mt-2">Masukkan kode voucher (misal: DORANMARKETPLACE10) di halaman Keranjang sebelum melanjutkan ke Checkout.</p>
                </details>
            </div>
        @endif
    </div>
</div>
@endsection
