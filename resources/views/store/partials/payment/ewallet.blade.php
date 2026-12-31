<div class="p-gutter-lg rounded-md bg-surface border border-outline-variant flex flex-col gap-gutter-md" data-ewallet-panel>
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-gutter-sm">
        <div class="flex items-center gap-2">
            <span class="w-10 h-10 rounded bg-primary-container text-on-primary-container flex items-center justify-center">
                <span class="material-symbols-outlined">account_balance_wallet</span>
            </span>
            <div>
                <p class="font-title text-title-md text-on-surface">Pembayaran E-Wallet Instan</p>
                <p class="font-label text-label-sm text-on-surface-variant tabular-nums">Kode Bayar: {{ $paymentDetail['payment_code'] }}</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full bg-surface-container-high border border-outline-variant font-label text-label-sm text-on-surface">
            E-Wallet (Dummy)
        </span>
    </div>

    <div class="flex flex-col gap-2">
        <p class="font-label text-label-sm text-on-surface-variant">1. Pilih Dompet Digital</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm">
            @foreach($paymentDetail['providers'] as $key => $provider)
                <label class="min-h-[44px] p-3 rounded bg-surface-container-low border border-outline-variant cursor-pointer flex items-start gap-2.5 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary-container/30">
                    <input
                        type="radio"
                        name="dummy_ewallet_provider"
                        value="{{ $key }}"
                        data-provider-name="{{ $provider['name'] }}"
                        class="mt-1 accent-primary"
                        @checked($loop->first)
                    >
                    <span class="flex flex-col">
                        <span class="font-title text-title-md text-on-surface">{{ $provider['name'] }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant">{{ $provider['tagline'] }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-sm items-end">
        <div class="sm:col-span-7 flex flex-col gap-1.5">
            <label for="ewallet-phone-input" class="font-label text-label-sm text-on-surface-variant">
                2. Nomor HP Terdaftar di E-Wallet
            </label>
            <input
                id="ewallet-phone-input"
                type="tel"
                inputmode="numeric"
                value="{{ $paymentDetail['default_phone'] }}"
                placeholder="08xxxxxxxxxx"
                data-ewallet-phone
                class="min-h-[44px] w-full px-3 py-2 rounded bg-surface-container-low border border-outline-variant text-on-surface font-body text-body-md tabular-nums focus:border-primary focus:outline-none"
            >
        </div>
        <div class="sm:col-span-5">
            <button
                type="button"
                data-ewallet-request
                class="min-h-[44px] w-full px-4 py-2 rounded bg-surface-container-high border border-primary/50 text-on-surface font-label text-label-md hover:border-primary transition-colors inline-flex items-center justify-center gap-2"
            >
                <span class="material-symbols-outlined text-[20px]">send_to_mobile</span>
                <span>Kirim Permintaan Bayar</span>
            </button>
        </div>
    </div>

    <p class="hidden font-body text-body-sm text-error" data-ewallet-error></p>

    <div class="hidden p-gutter-md rounded bg-success-container/30 border border-success/50 flex flex-col gap-2" data-ewallet-status>
        <div class="flex items-start gap-2">
            <span class="material-symbols-outlined text-success text-[22px] shrink-0">notifications_active</span>
            <div class="flex flex-col gap-1">
                <p class="font-title text-title-md text-on-surface" data-ewallet-status-title>Permintaan pembayaran terkirim</p>
                <p class="font-body text-body-sm text-on-surface-variant" data-ewallet-status-desc></p>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-outline-variant">
            <span class="font-label text-label-sm text-on-surface-variant tabular-nums">
                Kode Referensi: <strong class="text-on-surface">{{ $paymentDetail['payment_code'] }}</strong>
            </span>
            <button
                type="button"
                data-copy-text="{{ $paymentDetail['payment_code'] }}"
                class="min-h-[44px] px-3 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-sm hover:border-primary inline-flex items-center gap-1.5"
            >
                <span class="material-symbols-outlined text-[18px]" data-copy-icon>content_copy</span>
                <span data-copy-label>Salin Kode</span>
            </button>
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
