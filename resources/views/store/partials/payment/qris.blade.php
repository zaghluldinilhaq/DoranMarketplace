<div class="p-gutter-lg rounded-md bg-surface border border-outline-variant flex flex-col gap-gutter-md">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-gutter-sm">
        <div class="flex items-center gap-2">
            <span class="w-10 h-10 rounded bg-primary-container text-on-primary-container flex items-center justify-center">
                <span class="material-symbols-outlined">qr_code_2</span>
            </span>
            <div>
                <p class="font-title text-title-md text-on-surface">Scan Kode QRIS</p>
                <p class="font-label text-label-sm text-on-surface-variant tabular-nums">NMID: {{ $paymentDetail['nmid'] }}</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full bg-surface-container-high border border-outline-variant font-label text-label-sm text-on-surface">
            QRIS Nasional (Dummy)
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-center">
        <div class="md:col-span-5 flex flex-col items-center gap-3">
            <div class="w-56 h-56 sm:w-60 sm:h-60 p-3 rounded-md bg-on-surface border border-outline-variant shadow-sm" data-qr-container>
                {!! $paymentDetail['qr_svg'] !!}
            </div>
            <button
                type="button"
                data-download-qr
                data-filename="{{ $paymentDetail['qr_download_name'] }}"
                class="min-h-[44px] px-4 py-2 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md hover:border-primary transition-colors inline-flex items-center gap-2"
            >
                <span class="material-symbols-outlined text-[20px]">download</span>
                <span>Unduh Kode QR (.svg)</span>
            </button>
        </div>

        <div class="md:col-span-7 flex flex-col gap-gutter-sm">
            <div class="p-gutter-md rounded bg-surface-container-low border border-outline-variant flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-body text-body-sm text-on-surface-variant">Merchant</span>
                    <span class="font-title text-title-md text-on-surface">{{ $paymentDetail['merchant_name'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="font-body text-body-sm text-on-surface-variant">Referensi</span>
                    <span class="font-label text-label-md text-on-surface tabular-nums">{{ $paymentDetail['reference'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-outline-variant">
                    <span class="font-body text-body-sm text-on-surface-variant">Nominal Bayar</span>
                    <span class="font-title text-title-lg text-accent tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</span>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <p class="font-label text-label-sm text-on-surface-variant">Didukung oleh aplikasi:</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($paymentDetail['supported_apps'] as $appName)
                        <span class="px-2.5 py-1 rounded bg-surface-container border border-outline-variant font-label text-label-sm text-on-surface-variant">
                            {{ $appName }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @foreach($paymentDetail['instructions'] as $idx => $group)
        <details class="rounded bg-surface-container-low border border-outline-variant group" @if($idx === 0) open @endif>
            <summary class="min-h-[44px] px-gutter-md py-3 cursor-pointer list-none flex items-center justify-between gap-2 font-label text-label-md text-on-surface">
                <span>{{ $group['title'] }}</span>
                <span class="material-symbols-outlined text-[20px] text-on-surface-variant transition-transform group-open:rotate-180">expand_more</span>
            </summary>
            <ol class="px-gutter-md pb-gutter-md pt-1 list-decimal list-inside flex flex-col gap-1.5 font-body text-body-sm text-on-surface-variant">
                @foreach($group['steps'] as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </details>
    @endforeach
</div>
