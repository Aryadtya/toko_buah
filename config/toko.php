<?php

return [
    'ongkir' => ['maxim' => 10000, 'grab' => 12000], // placeholder, Rupiah
    'batas_bayar_menit' => 30,
    'selesai_otomatis_hari' => 3,
    'stok_menipis' => 5,
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@tokobuah.test'),
        'password' => env('ADMIN_PASSWORD', 'ganti-sandi-ini'),
    ],
];
