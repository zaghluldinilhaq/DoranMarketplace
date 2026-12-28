<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('DoranMarketplace%20logo.png') }}">
    <title>@yield('title', 'Admin Panel') — DoranMarketplace</title>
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
    </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
<div class="min-h-screen flex flex-col md:flex-row">
    <!-- Sidebar Menu (Sesuai Wireframe Modul Bagian 5.4) -->
    <aside class="w-full md:w-64 bg-surface-container-low border-b md:border-b-0 md:border-r border-outline-variant shrink-0 flex flex-col">
        <div class="p-4 border-b border-outline-variant flex items-center justify-between gap-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('DoranMarketplace%20logo.png') }}" alt="DoranMarketplace" class="w-10 h-10 rounded-lg object-cover border border-outline-variant/60 shrink-0">
                <div class="min-w-0">
                    <span class="font-display font-bold text-base text-on-surface block leading-tight truncate">DoranMarketplace</span>
                    <span class="text-xs text-accent">Admin Panel</span>
                </div>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-xs text-on-surface-variant hover:text-primary" title="Lihat Toko">Toko ↗</a>
                <form action="{{ route('logout') }}" method="POST" class="md:hidden">
                    @csrf
                    <button type="submit" class="text-xs text-error hover:underline">Keluar</button>
                </form>
            </div>
        </div>

        @php
            $menu = [
                ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                ['route' => 'admin.products.index', 'pattern' => 'admin.products.*', 'icon' => 'inventory_2', 'label' => 'Produk'],
                ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'category', 'label' => 'Kategori'],
                ['route' => 'admin.orders.index', 'pattern' => 'admin.orders.*', 'icon' => 'receipt_long', 'label' => 'Pesanan'],
                ['route' => 'admin.customers.index', 'pattern' => 'admin.customers.*', 'icon' => 'group', 'label' => 'Pelanggan'],
                ['route' => 'admin.vouchers.index', 'pattern' => 'admin.vouchers.*', 'icon' => 'confirmation_number', 'label' => 'Voucher'],
                ['route' => 'admin.banners.index', 'pattern' => 'admin.banners.*', 'icon' => 'view_carousel', 'label' => 'Banner'],
                ['route' => 'admin.returns.index', 'pattern' => 'admin.returns.*', 'icon' => 'assignment_return', 'label' => 'Retur'],
                ['route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'icon' => 'bar_chart', 'label' => 'Laporan'],
                ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'settings', 'label' => 'Pengaturan'],
            ];
        @endphp

        <nav class="p-3 flex md:flex-col gap-1 overflow-x-auto no-scrollbar">
            @foreach($menu as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-2.5 px-3 py-2 rounded text-sm font-medium shrink-0 {{ $active ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="mt-auto p-4 border-t border-outline-variant hidden md:block">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded border border-outline-variant text-sm text-on-surface-variant hover:text-error hover:border-error">
                    Keluar ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Admin Area -->
    <main class="flex-1 p-4 md:p-6 overflow-x-hidden flex flex-col gap-6">
        @if(session('success'))
            <div class="p-3 rounded bg-success-container text-on-success-container border border-success/30 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-3 rounded bg-error-container text-on-error-container border border-error/30 text-sm">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="p-3 rounded bg-error-container text-on-error-container border border-error/30 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
