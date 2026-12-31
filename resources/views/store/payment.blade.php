@extends('layouts.store')

@section('title', 'Pembayaran '.$order->order_number.' — DoranMarketplace')

@section('content')
@php
    $isPending = $order->status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN;
    $statusBadgeClass = match ($order->status) {
        \App\Models\Order::STATUS_DIBAYAR,
        \App\Models\Order::STATUS_DIPROSES,
        \App\Models\Order::STATUS_DIKIRIM,
        \App\Models\Order::STATUS_SELESAI => 'bg-success-container text-on-success-container',
        \App\Models\Order::STATUS_DIBATALKAN => 'bg-error-container text-on-error-container',
        default => 'bg-warning-container text-on-warning-container',
    };
    $paymentJsConfig = [
        'deadlineIso' => $order->payment_deadline_at?->toIso8601String(),
        'totalFormatted' => \App\Support\Money::rupiah($order->total),
        'orderNumber' => $order->order_number,
    ];
@endphp

<div class="max-w-4xl w-full mx-auto px-page-margin lg:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
    <div class="p-gutter-lg rounded-md bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-md">
        {{-- Header Pesanan --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-gutter-md">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant">Nomor Pesanan</p>
                <h1 class="font-headline text-headline-md text-on-surface tabular-nums">{{ $order->order_number }}</h1>
            </div>
            <span class="px-3 py-1.5 rounded-full {{ $statusBadgeClass }} font-label text-label-sm">
                {{ $order->statusLabel() }}
            </span>
        </div>

        {{-- Ringkasan Tagihan & Batas Waktu --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md p-gutter-md rounded bg-surface border border-outline-variant">
            <div class="flex flex-col gap-1">
                <p class="font-label text-label-sm text-on-surface-variant">Total Tagihan</p>
                <div class="flex items-center gap-2 flex-wrap">
                    <p class="font-headline text-headline-md text-accent tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</p>
                    <button
                        type="button"
                        data-copy-text="{{ $order->total }}"
                        aria-label="Salin nominal tagihan"
                        class="min-h-[44px] px-2.5 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-sm hover:border-primary transition-colors inline-flex items-center gap-1"
                    >
                        <span class="material-symbols-outlined text-[16px]" data-copy-icon>content_copy</span>
                        <span data-copy-label>Salin</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <p class="font-label text-label-sm text-on-surface-variant">Metode Pembayaran</p>
                <p class="font-title text-title-md text-on-surface">{{ $paymentDetail['label'] }}</p>
                <p class="font-body text-body-sm text-on-surface-variant">{{ $paymentDetail['description'] }}</p>
            </div>

            <div class="flex flex-col gap-1">
                <p class="font-label text-label-sm text-on-surface-variant">Batas Waktu Bayar</p>
                <p class="font-title text-title-md text-on-surface tabular-nums">
                    {{ $order->payment_deadline_at?->format('d M Y, H:i') }} WIB
                </p>
                @if($isPending && $order->payment_deadline_at)
                    <p class="font-label text-label-sm text-warning tabular-nums inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                        <span>Sisa waktu: <strong data-payment-countdown>--:--:--</strong></span>
                    </p>
                @endif
            </div>
        </div>

        @if($isPending)
            {{-- Panel Instruksi & Detail Spesifik Metode Pembayaran Dummy --}}
            @if($paymentDetail['type'] === 'qris')
                @include('store.partials.payment.qris')
            @elseif($paymentDetail['type'] === 'va')
                @include('store.partials.payment.va')
            @elseif($paymentDetail['type'] === 'ewallet')
                @include('store.partials.payment.ewallet')
            @endif

            {{-- Panel Simulasi Sandbox / Dummy --}}
            <div class="p-gutter-md rounded bg-primary-container/30 border border-primary/40 flex flex-col gap-gutter-sm">
                <div class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-primary text-[22px] shrink-0">science</span>
                    <div>
                        <p class="font-title text-title-md text-on-surface">Simulasi Konfirmasi Pembayaran (Mode Dummy)</p>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Setelah mencoba tampilan {{ $paymentDetail['short'] }} di atas, gunakan tombol di bawah untuk mensimulasikan pembayaran berhasil atau kedaluwarsa (stok otomatis kembali).
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-gutter-sm pt-2">
                    <form action="{{ route('payment.simulate', $order->order_number) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="pay">
                        <button type="submit" class="min-h-[44px] px-5 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-opacity inline-flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                            <span>Bayar Sekarang (Simulasi Berhasil)</span>
                        </button>
                    </form>
                    <form action="{{ route('payment.simulate', $order->order_number) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="expire">
                        <button type="submit" class="min-h-[44px] px-4 py-3 rounded border border-error text-error font-label text-label-md hover:bg-error-container hover:text-on-error-container transition-colors inline-flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">timer_off</span>
                            <span>Simulasi Kedaluwarsa</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="p-gutter-md rounded bg-surface border border-outline-variant flex flex-col gap-2">
                <p class="font-title text-title-md text-on-surface">Status Pembayaran: {{ strtoupper($order->payment?->status ?? $order->statusLabel()) }}</p>
                <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                    Referensi: {{ $paymentDetail['reference'] }}
                    @if($order->payment?->paid_at)
                        &middot; Dibayar pada {{ $order->payment->paid_at->format('d M Y, H:i') }} WIB
                    @endif
                </p>
                <div class="flex flex-wrap gap-gutter-sm pt-2">
                    <a href="{{ route('order.confirmation', $order->order_number) }}" class="min-h-[44px] px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-md inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                        <span>Lihat Konfirmasi Pesanan</span>
                    </a>
                    <a href="{{ route('catalog.index') }}" class="min-h-[44px] px-5 py-2.5 rounded border border-outline-variant text-on-surface font-label text-label-md hover:border-primary inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">storefront</span>
                        <span>Kembali ke Katalog</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- Ringkasan Item Pesanan --}}
        <details class="rounded bg-surface border border-outline-variant group">
            <summary class="min-h-[44px] px-gutter-md py-3 cursor-pointer list-none flex items-center justify-between gap-2 font-label text-label-md text-on-surface">
                <span class="inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant">shopping_bag</span>
                    <span>Rincian Item Pesanan ({{ $order->items->sum('qty') }} item)</span>
                </span>
                <span class="material-symbols-outlined text-[20px] text-on-surface-variant transition-transform group-open:rotate-180">expand_more</span>
            </summary>
            <div class="px-gutter-md pb-gutter-md pt-2 border-t border-outline-variant flex flex-col gap-2">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between gap-3 font-body text-body-sm">
                        <div class="text-on-surface">
                            <span>{{ $item->product_name }}</span>
                            <span class="text-on-surface-variant">({{ $item->variant_name }}) &times; {{ $item->qty }}</span>
                        </div>
                        <span class="text-on-surface tabular-nums shrink-0">{{ \App\Support\Money::rupiah($item->price * $item->qty) }}</span>
                    </div>
                @endforeach
                <div class="pt-2 mt-1 border-t border-outline-variant flex flex-col gap-1 font-body text-body-sm">
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Ongkos Kirim ({{ $order->shipment?->courier ?? 'Kurir' }})</span>
                        <span class="tabular-nums">{{ \App\Support\Money::rupiah($order->shipping_cost) }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-success">
                            <span>Diskon Voucher</span>
                            <span class="tabular-nums">-{{ \App\Support\Money::rupiah($order->discount) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between font-title text-title-md text-on-surface pt-1">
                        <span>Total Bayar</span>
                        <span class="text-accent tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</span>
                    </div>
                </div>
            </div>
        </details>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const paymentConfig = @json($paymentJsConfig);

    // 1. Live Countdown Batas Waktu Bayar
    const countdownEl = document.querySelector('[data-payment-countdown]');
    if (countdownEl && paymentConfig.deadlineIso) {
        const deadlineMs = Date.parse(paymentConfig.deadlineIso);
        const renderCountdown = () => {
            const diffSec = Math.max(0, Math.floor((deadlineMs - Date.now()) / 1000));
            if (diffSec === 0) {
                countdownEl.textContent = '00:00:00 (Waktu habis)';
                return false;
            }
            const hours = String(Math.floor(diffSec / 3600)).padStart(2, '0');
            const mins = String(Math.floor((diffSec % 3600) / 60)).padStart(2, '0');
            const secs = String(diffSec % 60).padStart(2, '0');
            countdownEl.textContent = `${hours}:${mins}:${secs}`;
            return true;
        };
        if (renderCountdown()) {
            const timerId = window.setInterval(() => {
                if (!renderCountdown()) {
                    window.clearInterval(timerId);
                }
            }, 1000);
        }
    }

    // 2. Salin ke Clipboard (Nomor VA, Nominal, Kode E-Wallet)
    const copyButtons = document.querySelectorAll('[data-copy-text]');
    copyButtons.forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text') || '';
            if (!text) return;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const helper = document.createElement('textarea');
                    helper.value = text;
                    helper.setAttribute('readonly', '');
                    helper.style.position = 'absolute';
                    helper.style.left = '-9999px';
                    document.body.appendChild(helper);
                    helper.select();
                    document.execCommand('copy');
                    document.body.removeChild(helper);
                }

                const labelEl = btn.querySelector('[data-copy-label]');
                const iconEl = btn.querySelector('[data-copy-icon]');
                const originalLabel = labelEl ? labelEl.textContent : '';
                if (labelEl) labelEl.textContent = 'Tersalin';
                if (iconEl) iconEl.textContent = 'check';

                window.setTimeout(() => {
                    if (labelEl) labelEl.textContent = originalLabel;
                    if (iconEl) iconEl.textContent = 'content_copy';
                }, 1800);
            } catch (_) {
                // Fallback diam jika izin clipboard ditolak browser
            }
        });
    });

    // 3. Unduh QRIS Dummy (.svg)
    const downloadQrBtn = document.querySelector('[data-download-qr]');
    const qrContainer = document.querySelector('[data-qr-container]');
    if (downloadQrBtn && qrContainer) {
        downloadQrBtn.addEventListener('click', () => {
            const svgEl = qrContainer.querySelector('svg');
            if (!svgEl) return;

            const serializer = new XMLSerializer();
            const svgString = serializer.serializeToString(svgEl);
            const blob = new Blob([svgString], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = downloadQrBtn.getAttribute('data-filename') || `QRIS-${paymentConfig.orderNumber}.svg`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        });
    }

    // 4. Simulasi Permintaan Bayar E-Wallet (GoPay / OVO / DANA)
    const ewalletPanel = document.querySelector('[data-ewallet-panel]');
    if (ewalletPanel) {
        const phoneInput = ewalletPanel.querySelector('[data-ewallet-phone]');
        const requestBtn = ewalletPanel.querySelector('[data-ewallet-request]');
        const errorEl = ewalletPanel.querySelector('[data-ewallet-error]');
        const statusBox = ewalletPanel.querySelector('[data-ewallet-status]');
        const statusTitle = ewalletPanel.querySelector('[data-ewallet-status-title]');
        const statusDesc = ewalletPanel.querySelector('[data-ewallet-status-desc]');

        if (requestBtn && phoneInput && errorEl && statusBox) {
            requestBtn.addEventListener('click', () => {
                const digits = (phoneInput.value || '').replace(/\D+/g, '');
                if (digits.length < 9 || digits.length > 15) {
                    errorEl.textContent = 'Masukkan nomor HP e-wallet yang valid (9–15 digit angka).';
                    errorEl.classList.remove('hidden');
                    statusBox.classList.add('hidden');
                    return;
                }

                const selected = ewalletPanel.querySelector('input[name="dummy_ewallet_provider"]:checked');
                const providerName = selected ? (selected.getAttribute('data-provider-name') || 'E-Wallet') : 'GoPay';

                errorEl.classList.add('hidden');
                if (statusTitle) {
                    statusTitle.textContent = `Notifikasi pembayaran ${providerName} terkirim (Dummy)`;
                }
                if (statusDesc) {
                    statusDesc.textContent = `Permintaan pembayaran sebesar ${paymentConfig.totalFormatted} telah dikirim ke akun ${providerName} (${digits}). Klik "Bayar Sekarang (Simulasi Berhasil)" di bawah untuk menyelesaikan pesanan.`;
                }
                statusBox.classList.remove('hidden');
            });
        }
    }
})();
</script>
@endpush
