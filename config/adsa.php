<?php
return [
    'admin_user' => env('ADMIN_USER', 'admin'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'sheet_url' => env('SHEET_WEBHOOK_URL'),
    'sheet_token' => env('SHEET_TOKEN'),
    'wa' => env('COMPANY_WA', '628xxxxxxxxxx'),
    'bank' => env('COMPANY_BANK', 'BCA 000000000 a.n. Adsa Trans Wisata'),
    // Paket wisata (per orang) + armada sewa (per hari, include BBM)
    'packages' => [
        // Wisata
        ['name' => 'Open Trip Bromo', 'price' => 450000, 'unit' => 'orang', 'units' => null, 'photo' => null],
        ['name' => 'Wisata Jogja 3 Hari', 'price' => 1250000, 'unit' => 'orang', 'units' => null, 'photo' => null],
        ['name' => 'Tour Bali 4 Hari', 'price' => 2350000, 'unit' => 'orang', 'units' => null, 'photo' => null],
        // Armada — include BBM + driver
        // 4 Commuter, 1 Premio, 1 Elf Long, 1 Bus
        ['name' => 'Toyota Commuter + Driver', 'price' => 1300000, 'unit' => 'hari', 'units' => 4, 'photo' => null],
        ['name' => 'Toyota Premio + Driver', 'price' => 900000, 'unit' => 'hari', 'units' => 1, 'photo' => null],
        ['name' => 'Isuzu Elf Long + Driver', 'price' => 1500000, 'unit' => 'hari', 'units' => 1, 'photo' => null],
        ['name' => 'Bus + Driver', 'price' => 2500000, 'unit' => 'hari', 'units' => 1, 'photo' => null],
    ],
];
