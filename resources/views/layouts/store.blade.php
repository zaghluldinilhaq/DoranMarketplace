<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('DoranMarketplace%20logo.png') }}">
    <title>@yield('title', ($storeSettings['store_name'] ?? 'DoranMarketplace').' — Toko Game Digital & Konsol Modern')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary': '#818CF8',
                        'on-primary': '#0F172A',
                        'primary-container': '#1E1B4B',
                        'on-primary-container': '#E0E7FF',
                        'accent': '#22D3EE',
                        'on-accent': '#082F49',
                        'accent-container': '#164E63',
                        'on-accent-container': '#CFFAFE',
                        'surface': '#0B0F19',
                        'surface-container-low': '#131926',
                        'surface-container': '#1B2335',
                        'surface-container-high': '#242E44',
                        'on-surface': '#F1F5F9',
                        'on-surface-variant': '#94A3B8',
                        'outline': '#64748B',
                        'outline-variant': '#283349',
                        'success': '#34D399',
                        'on-success': '#022C22',
                        'success-container': '#064E3B',
                        'on-success-container': '#D1FAE5',
                        'warning': '#FBBF24',
                        'on-warning': '#451A03',
                        'warning-container': '#451A03',
                        'on-warning-container': '#FEF3C7',
                        'error': '#F87171',
                        'on-error': '#450A0A',
                        'error-container': '#7F1D1D',
                        'on-error-container': '#FEE2E2',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '10px',
                        'md': '14px',
                        'lg': '18px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '48px',
                        'page-margin': '16px',
                    },
                    fontFamily: {
                        'display': ['"Space Grotesk"', 'sans-serif'],
                        'headline': ['"Space Grotesk"', 'sans-serif'],
                        'title': ['"Space Grotesk"', 'sans-serif'],
                        'body': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'label': ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    fontSize: {
                        'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'display-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-lg': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '600' }],
                        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.15px', fontWeight: '600' }],
                        'title-lg': ['20px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
                        'body-lg': ['18px', { lineHeight: '27px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                        'label-lg': ['16px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'label-md': ['14px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        html.dark {
            color-scheme: dark;
        }
        html, body {
            background-color: #0B0F19;
            color: #F1F5F9;
        }
        input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        select,
        textarea {
            color: #F1F5F9;
        }
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        details summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
<div class="min-h-screen flex flex-col bg-surface">

    <!-- Sticky Header (Shell Parity dengan Desain Figma DoranMarketplace) -->
    <header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg pt-3 pb-2 flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-md">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0">
                    <img src="{{ asset('DoranMarketplace%20logo.png') }}" alt="{{ $storeSettings['store_name'] ?? 'DoranMarketplace' }}" class="w-10 h-10 rounded-lg object-cover border border-outline-variant/60 shrink-0">
                    <span class="font-display text-title-lg text-on-surface tracking-tight">{{ $storeSettings['store_name'] ?? 'DoranMarketplace' }}</span>
                </a>

                <!-- Desktop Search -->
                <div class="hidden md:flex flex-1 max-w-xl">
                    <form action="{{ route('catalog.index') }}" method="GET" role="search" class="relative flex items-center w-full bg-surface-container-low border border-outline-variant rounded focus-within:border-primary transition-colors">
                        <input name="q" value="{{ request('q') }}" type="search" aria-label="Cari game, voucher, atau gear" placeholder="Cari game, voucher, atau gear..." class="w-full bg-transparent border-0 py-2 pl-gutter-md pr-10 text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-0">
                        <button type="submit" aria-label="Cari" class="absolute right-2 inline-flex items-center justify-center w-8 h-8 rounded text-on-surface-variant hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                        </button>
                    </form>
                </div>

                <!-- Account & Cart Actions -->
                <div class="flex items-center gap-gutter-xs shrink-0">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-primary-container text-on-primary-container font-label text-label-sm hover:opacity-90">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">admin_panel_settings</span>
                                Admin
                            </a>
                        @endif
                        <a href="{{ route('account.index') }}" aria-label="Akun saya" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-on-surface hover:bg-surface-container transition-colors font-label text-label-sm">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
                            <span class="hidden sm:inline max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" aria-label="Masuk atau daftar" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-on-surface hover:bg-surface-container transition-colors font-label text-label-sm">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
                            <span class="hidden sm:inline">Masuk</span>
                        </a>
                    @endauth

                    <a href="{{ route('cart.index') }}" aria-label="Keranjang belanja, {{ $headerCartCount ?? 0 }} item" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-on-surface hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">shopping_bag</span>
                        @if(($headerCartCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-primary text-on-primary font-label tabular-nums text-label-sm">
                                {{ $headerCartCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Mobile Search -->
            <div class="md:hidden">
                <form action="{{ route('catalog.index') }}" method="GET" role="search" class="relative flex items-center w-full bg-surface-container-low border border-outline-variant rounded focus-within:border-primary transition-colors">
                    <input name="q" value="{{ request('q') }}" type="search" aria-label="Cari game, voucher, atau gear" placeholder="Cari game, voucher, atau gear..." class="w-full bg-transparent border-0 py-2 pl-gutter-md pr-10 text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-0">
                    <button type="submit" aria-label="Cari" class="absolute right-2 inline-flex items-center justify-center w-8 h-8 rounded text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                    </button>
                </form>
            </div>

            <!-- Horizontal Category Navigation Bar -->
            <nav aria-label="Kategori utama" class="flex items-center gap-gutter-sm overflow-x-auto no-scrollbar pt-1">
                <a href="{{ route('catalog.index') }}" class="shrink-0 px-3 py-1.5 rounded-full {{ request()->routeIs('catalog.index') && !request()->filled('kategori') && !request()->boolean('promo') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }} font-label text-label-md transition-colors">
                    Semua
                </a>
                @foreach(($headerNavCategories ?? collect()) as $navCat)
                    @php
                        $isActiveCat = collect((array) request('kategori'))->contains($navCat->slug);
                    @endphp
                    <a href="{{ route('catalog.index', ['kategori' => $navCat->slug]) }}" class="shrink-0 px-3 py-1.5 rounded-full {{ $isActiveCat ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }} font-label text-label-md transition-colors">
                        {{ $navCat->name }}
                    </a>
                @endforeach
                <a href="{{ route('catalog.index', ['promo' => 1]) }}" class="shrink-0 px-3 py-1.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-md transition-colors">
                    Promo
                </a>
            </nav>
        </div>
    </header>

    <!-- Flash Alerts -->
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-page-margin lg:px-gutter-lg pt-gutter-md">
            @if(session('success'))
                <div class="p-3 rounded bg-success-container text-on-success-container border border-success/30 text-body-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-3 rounded bg-error-container text-on-error-container border border-error/30 text-body-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="p-3 rounded bg-error-container text-on-error-container border border-error/30 text-body-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1 flex flex-col gap-gutter-xl pb-section">
        @yield('content')
    </main>

    <!-- Footer (Shell Parity) -->
    <footer class="bg-surface-container-low border-t border-outline-variant text-on-surface mt-auto">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm">
                        <img src="{{ asset('DoranMarketplace%20logo.png') }}" alt="{{ $storeSettings['store_name'] ?? 'DoranMarketplace' }}" class="w-12 h-12 rounded-lg object-cover border border-outline-variant/60 shrink-0">
                        <span class="font-display text-title-lg text-on-surface">{{ $storeSettings['store_name'] ?? 'DoranMarketplace' }}</span>
                    </div>
                    <p class="font-body text-body-md text-on-surface-variant max-w-prose">
                        {{ $storeSettings['store_tagline'] ?? 'Toko game digital, kaset konsol original, dan perlengkapan gaming terpercaya di Indonesia.' }}
                    </p>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        {{ $storeSettings['store_address'] ?? 'Jl. Senopati No. 88, Jakarta Selatan' }}
                    </p>
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <h3 class="font-title text-title-md text-on-surface">Hubungi &amp; Bantuan</h3>
                    <a href="{{ route('info.contact') }}" class="inline-flex items-center gap-gutter-sm text-body-md text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
                        <span>WhatsApp: {{ $storeSettings['whatsapp'] ?? '+62 812-3456-7890' }}</span>
                    </a>
                    <div class="flex flex-wrap items-center gap-gutter-md pt-1">
                        <a href="{{ route('info.about') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">Tentang Kami</a>
                        <a href="{{ route('info.faq') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">FAQ</a>
                        <a href="{{ route('info.policy') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">Kebijakan &amp; Retur</a>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <h3 class="font-title text-title-md text-on-surface">Metode Pembayaran</h3>
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="px-3 py-1.5 rounded bg-surface-container border border-outline-variant text-on-surface font-label text-label-md">QRIS</span>
                        <span class="px-3 py-1.5 rounded bg-surface-container border border-outline-variant text-on-surface font-label text-label-md">BCA</span>
                        <span class="px-3 py-1.5 rounded bg-surface-container border border-outline-variant text-on-surface font-label text-label-md">Mandiri</span>
                        <span class="px-3 py-1.5 rounded bg-surface-container border border-outline-variant text-on-surface font-label text-label-md">GoPay</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-outline-variant pt-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-sm text-on-surface-variant">
                    © {{ date('Y') }} {{ $storeSettings['store_name'] ?? 'DoranMarketplace' }} Indonesia. Hak cipta dilindungi.
                </p>
                <div class="flex items-center gap-gutter-md text-label-sm text-on-surface-variant">
                    <a href="{{ route('catalog.index') }}" class="hover:text-primary">Katalog</a>
                    <a href="{{ route('cart.index') }}" class="hover:text-primary">Keranjang</a>
                    <a href="{{ route('login') }}" class="hover:text-primary">Akun</a>
                </div>
            </div>
        </div>
    </footer>

</div>
@stack('scripts')
</body>
</html>
