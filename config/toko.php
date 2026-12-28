<?php

return [
    // Ganti dengan password & rekening Anda (bisa juga lewat file .env)
    'admin_password' => env('ADMIN_PASSWORD', 'bunstory123'),
    'bank' => env('TOKO_BANK', 'BNI'),
    'rekening' => env('TOKO_REKENING', ' 2084706933'),
    'atas_nama' => env('TOKO_ATAS_NAMA', 'BunStory'),

    // Pilihan custom => harga tambahan per pesanan (0 = gratis)
    'custom' => [
        'Extra Daging' => 0,
        'Extra Sayur' => 0,
        'Saus Mentai' => 0,
        'Roti Toasted' => 0,
    ],
];
