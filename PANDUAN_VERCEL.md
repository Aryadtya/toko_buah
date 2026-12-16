# Panduan Deploy Toko Buah ke Vercel

Aplikasi dijalankan sebagai container (FrankenPHP) di Vercel, dengan database Postgres dari Vercel Marketplace.
Foto produk dan foto bukti komplain disimpan di database (tabel `berkas`).

## Yang berubah dari versi lokal
| Hal | Lokal (Laragon) | Vercel |
| --- | --- | --- |
| Database | MySQL | Postgres (`DB_CONNECTION=pgsql`) |
| Foto | `storage/app/public` | Tabel `berkas` (`FOTO_DISK=database`) |
| Pesanan kedaluwarsa dan selesai otomatis | `php artisan schedule:work` | Dijalankan saat ada pengunjung (`TUGAS_VIA_PERMINTAAN=true`) |
| Alamat https | `APP_URL` lokal | `APP_FORCE_HTTPS=true` |

Di lokal tidak ada yang perlu diubah: nilai bawaan tetap `public` dan tugas berkala mati.

## Langkah
1. **Push ke GitHub.** Salin file dari ZIP ke folder proyek (timpa bila diminta), lalu `git add .`, `git commit`, `git push`.
2. **Import proyek di Vercel.** Add New Project, pilih repo `toko_buah`. Biarkan pengaturan build bawaan; `vercel.json` sudah mengarah ke `Dockerfile`.
3. **Isi Environment Variables** sesuai `.env.vercel.example`.
4. **Buat database.** Project, tab Storage, pilih Postgres dari Marketplace, lalu hubungkan ke proyek.
5. **Buat tabel dan akun admin** dari komputer Anda (satu kali). PHP di Laragon perlu ekstensi `pdo_pgsql` aktif (`extension=pdo_pgsql` di `php.ini`).
   ```powershell
   $env:DB_CONNECTION="pgsql"
   $env:DB_URL="<alamat koneksi dari integrasi Postgres>"
   $env:DB_HOST=""; $env:DB_PORT=""
   $env:ADMIN_EMAIL="email-admin-anda"
   $env:ADMIN_PASSWORD="sandi-kuat-anda"
   php artisan migrate --force --seed
   ```
   Kalau `DB_HOST` dan `DB_PORT` kosong menimbulkan error, hapus dengan `Remove-Item Env:DB_HOST, Env:DB_PORT`.
6. **Deploy ulang** (Deployments, Redeploy) lalu buka alamat `.vercel.app`.
7. **Midtrans.** Di dashboard Midtrans (Sandbox), isi Payment Notification URL dengan `https://ALAMAT-ANDA/midtrans/notification`.

## Update berikutnya
- Ubah kode, `git push`: Vercel memasang otomatis.
- Bila ada migration baru, jalankan `php artisan migrate --force` dengan variabel seperti langkah 5 sebelum atau sesudah deploy.

## Catatan
- Paket Hobby Vercel untuk penggunaan non-komersial. Bila toko dipakai berjualan sungguhan, pertimbangkan paket berbayar.
- Foto disimpan di database. Batas unggah tetap 2 MB per foto. Untuk toko dengan banyak foto, pindahkan ke penyimpanan objek.
- Bila koneksi ke database lewat alamat pooled bermasalah, coba alamat koneksi langsung (non-pooled) dari penyedia database.
