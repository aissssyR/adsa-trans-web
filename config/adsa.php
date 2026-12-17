<?php
return [
    'admin_user' => env('ADMIN_USER', 'admin'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'sheet_url' => env('SHEET_WEBHOOK_URL'),
    'sheet_token' => env('SHEET_TOKEN'),
    'wa' => env('COMPANY_WA', '628xxxxxxxxxx'),
    'bank' => env('COMPANY_BANK', 'BCA 000000000 a.n. Adsa Trans Wisata'),
    // Contoh paket & harga, ganti dengan yang asli
    'packages' => [
        'bromo' => ['name' => 'Open Trip Bromo', 'price' => 450000, 'unit' => 'orang'],
        'jogja' => ['name' => 'Wisata Jogja 3 Hari', 'price' => 1250000, 'unit' => 'orang'],
        'bali'  => ['name' => 'Tour Bali 4 Hari', 'price' => 2350000, 'unit' => 'orang'],
        'hiace' => ['name' => 'Sewa Hiace + Driver', 'price' => 1300000, 'unit' => 'hari'],
    ],
];
