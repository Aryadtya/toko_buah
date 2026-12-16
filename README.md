# Toko Buah Online

Website toko buah (Laravel 12, Blade, Tailwind, Alpine.js, MySQL). Kebutuhan lengkap ada di `PRD.md`.

## Cara memasang

Butuh PHP 8.3, Composer, Node.js, dan MySQL (Laragon).

```powershell
composer install
npm install
```

Salin `.env.example` menjadi `.env`, lalu:

```powershell
php artisan key:generate
```

Buat database `toko_buah` (dan `toko_buah_test` untuk pengujian), kemudian:

```powershell
php artisan migrate --seed
php artisan storage:link
npm run build
```

## Menjalankan

```powershell
php artisan serve
```

Buka alamat yang ditampilkan. Untuk pesanan kedaluwarsa dan selesai otomatis, jalankan di jendela lain:

```powershell
php artisan schedule:work
```

## Akun contoh (dari seeder)

| Peran | Email | Sandi |
| --- | --- | --- |
| Admin | nilai `ADMIN_EMAIL` | nilai `ADMIN_PASSWORD` |
| Pelanggan (hanya `APP_ENV=local`) | `pelanggan@tokobuah.test` | lihat `database/seeders/DatabaseSeeder.php` |

Ganti sandi admin sebelum dipakai sungguhan.

## Pembayaran online (Midtrans sandbox)

1. Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` di `.env`.
2. Webhook butuh alamat publik: jalankan `ngrok http 8000` atau `cloudflared tunnel --url http://127.0.0.1:8000`, lalu isi `https://<alamat-tunnel>/midtrans/notification` sebagai Payment Notification URL di dashboard Midtrans.
3. Tanpa gateway (hanya lokal): `php artisan toko:simulasi-bayar KODE-PESANAN`.

## Lupa sandi

Saat `MAIL_MAILER=log`, tautan reset ada di `storage/logs/laravel.log`.

## Pengujian dan format kode

```powershell
php artisan test
./vendor/bin/pint
```

## Uji dari ponsel (Wi-Fi yang sama)

```powershell
php artisan serve --host=0.0.0.0
```

Buka `http://IP-komputer:8000` di ponsel.
