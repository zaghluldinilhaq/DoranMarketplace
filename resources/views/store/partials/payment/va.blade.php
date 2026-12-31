<div class="p-gutter-lg rounded-md bg-surface border border-outline-variant flex flex-col gap-gutter-md">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-gutter-sm">
        <div class="flex items-center gap-2">
            <span class="w-10 h-10 rounded bg-primary-container text-on-primary-container flex items-center justify-center">
                <span class="material-symbols-outlined">account_balance</span>
            </span>
            <div>
                <p class="font-title text-title-md text-on-surface">{{ $paymentDetail['bank_name'] }}</p>
                <p class="font-label text-label-sm text-on-surface-variant tabular-nums">Kode Perusahaan: {{ $paymentDetail['company_code'] }}</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full bg-surface-container-high border border-outline-variant font-label text-label-sm text-on-surface">
            Virtual Account (Dummy)
        </span>
    </div>

    <div class="p-gutter-md rounded bg-surface-container-low border border-outline-variant flex flex-col gap-gutter-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant">Nomor Virtual Account {{ $paymentDetail['bank_code'] }}</p>
                <p class="font-headline text-headline-md text-on-surface tabular-nums tracking-wider break-all">
                    {{ $paymentDetail['va_number_formatted'] }}
                </p>
            </div>
            <button
                type="button"
                data-copy-text="{{ $paymentDetail['va_number_raw'] }}"
                class="min-h-[44px] px-4 py-2 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md hover:border-primary transition-colors inline-flex items-center justify-center gap-2 shrink-0"
            >
                <span class="material-symbols-outlined text-[20px]" data-copy-icon>content_copy</span>
                <span data-copy-label>Salin Nomor VA</span>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant">Nama Penerima</p>
                <p class="font-body text-body-md text-on-surface">{{ $paymentDetail['account_name'] }}</p>
            </div>
            <div class="flex items-center justify-between sm:justify-end gap-3">
                <div class="sm:text-right">
                    <p class="font-label text-label-sm text-on-surface-variant">Total Transfer</p>
                    <p class="font-title text-title-lg text-accent tabular-nums">{{ \App\Support\Money::rupiah($order->total) }}</p>
                </div>
                <button
                    type="button"
                    data-copy-text="{{ $order->total }}"
                    class="min-h-[44px] px-3 py-2 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-sm hover:border-primary transition-colors inline-flex items-center gap-1.5 shrink-0"
                >
                    <span class="material-symbols-outlined text-[18px]" data-copy-icon>content_copy</span>
                    <span data-copy-label>Salin</span>
                </button>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <p class="font-label text-label-sm text-on-surface-variant">Panduan Pembayaran {{ $paymentDetail['bank_code'] }}</p>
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
</div>
