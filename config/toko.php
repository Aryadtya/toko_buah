<?php

return [
    'ongkir' => ['maxim' => 10000, 'grab' => 12000], // placeholder, Rupiah
    'batas_bayar_menit' => 30,
    'selesai_otomatis_hari' => 3,
    'stok_menipis' => 5,
    // Tempat foto: 'public' (storage/app/public) atau 'database' (untuk Vercel).
    'disk_foto' => env('FOTO_DISK', 'public'),
    // true di Vercel: jalankan tugas berkala saat ada pengunjung (cron gratis hanya sekali sehari).
    'tugas_via_permintaan' => (bool) env('TUGAS_VIA_PERMINTAAN', false),
    // true di Vercel: paksa tautan memakai https.
    'paksa_https' => (bool) env('APP_FORCE_HTTPS', false),
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@tokobuah.test'),
        'password' => env('ADMIN_PASSWORD', 'ganti-sandi-ini'),
    ],
];
