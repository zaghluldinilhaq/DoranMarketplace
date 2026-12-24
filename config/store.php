<?php

return [
    'dummy_mode' => (bool) env('STORE_DUMMY_MODE', true),
    'payment_expiry_hours' => (int) env('STORE_PAYMENT_EXPIRY_HOURS', 24),
    'webhook_secret' => env('STORE_WEBHOOK_SECRET', 'doranmarketplace-dummy-webhook-secret'),

    'couriers' => [
        'digital' => [
            'courier' => 'DoranMarketplace Digital',
            'service' => 'Kirim Kode Instan',
            'base_cost' => 0,
            'per_kg_cost' => 0,
            'eta' => 'Instan (otomatis)',
        ],
        'jne_reg' => [
            'courier' => 'JNE',
            'service' => 'Reguler',
            'base_cost' => 15000,
            'per_kg_cost' => 9000,
            'eta' => '2-3 hari kerja',
        ],
        'jnt_exp' => [
            'courier' => 'J&T',
            'service' => 'Express',
            'base_cost' => 18000,
            'per_kg_cost' => 10000,
            'eta' => '1-2 hari kerja',
        ],
        'sicepat_best' => [
            'courier' => 'SiCepat',
            'service' => 'BEST (Besok Sampai)',
            'base_cost' => 24000,
            'per_kg_cost' => 12000,
            'eta' => '1 hari kerja',
        ],
    ],

    'payment_methods' => [
        'qris' => [
            'label' => 'QRIS (Semua E-Wallet & Mobile Banking)',
            'short' => 'QRIS',
            'description' => 'Scan QR otomatis terverifikasi dalam hitungan detik.',
        ],
        'va_bca' => [
            'label' => 'BCA Virtual Account',
            'short' => 'BCA',
            'description' => 'Transfer Virtual Account BCA tanpa biaya admin tambahan.',
        ],
        'va_mandiri' => [
            'label' => 'Mandiri Virtual Account',
            'short' => 'Mandiri',
            'description' => 'Pembayaran via Livin by Mandiri atau ATM Mandiri.',
        ],
        'ewallet_gopay' => [
            'label' => 'GoPay / E-Wallet',
            'short' => 'GoPay',
            'description' => 'Bayar instan langsung dari aplikasi GoPay / OVO / DANA.',
        ],
    ],
];
