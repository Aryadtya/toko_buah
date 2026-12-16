# PRD: Website Toko Buah Online

Dokumen ini adalah satu-satunya sumber kebenaran untuk membangun aplikasi. Agent (Codex) wajib membacanya sampai habis sebelum menulis kode, mengerjakan per milestone (bagian 15), dan tidak mengubah isi dokumen ini tanpa persetujuan pemilik proyek.

Versi: 1.0 · Tanggal: 2026-12-16 · Bahasa antarmuka aplikasi: Indonesia · Konteks: tugas besar UAS Teknik Informatika

---

## 1. Ringkasan produk

Website toko buah online dengan dua pengguna terdaftar (pelanggan dan admin) dan satu pengunjung tanpa akun.

- Pengunjung boleh melihat katalog buah, stok tersisa, ulasan, dan bintang tanpa login.
- Pelanggan harus login untuk memakai keranjang dan checkout, lalu memilih alamat, layanan antar (Maxim atau Grab), dan metode bayar (online atau COD).
- Pembayaran online (QRIS, transfer bank/mobile banking, e-wallet seperti DANA) lewat satu payment gateway.
- Pelanggan bisa melacak pesanan, mengonfirmasi pesanan diterima, menulis ulasan bintang, mengajukan komplain, mengatur profil, mengganti sandi, dan memakai lupa password.
- Admin punya dashboard penjualan dan mengelola buah (termasuk tampil atau sembunyi di web dan stok), pesanan, pengiriman, komplain, dan ulasan.

## 2. Cakupan

### Termasuk (in scope)

Semua fitur F01 sampai F18 di bagian 9.

### Tidak termasuk (out of scope), jangan dikerjakan

- Integrasi API Maxim atau Grab. Admin memesan kurir secara manual di luar sistem, lalu mengisi status pengiriman di sistem.
- Voucher, diskon, poin, multi-toko, multi-bahasa, refund otomatis.
- Notifikasi WhatsApp atau SMS.
- Verifikasi email, autentikasi dua langkah, login sosial.
- Ekspor laporan PDF atau Excel.
- Aplikasi mobile, SPA, atau API publik. Semua halaman dirender server (Blade).

## 3. Peran pengguna

| Peran | Login | Hak akses |
| --- | --- | --- |
| Pengunjung | Tidak | Katalog, detail buah, ulasan, daftar akun, login, lupa password |
| Pelanggan (`customer`) | Ya | Semua hak pengunjung, ditambah keranjang, alamat, checkout, pesanan sendiri, ulasan, komplain, profil |
| Admin (`admin`) | Ya | Semua halaman di prefix `/admin` |

Aturan peran: disimpan di kolom `users.role` (`admin` atau `customer`). Tanpa paket permission pihak ketiga; cukup middleware `admin` dan Policy.

## 4. Keputusan teknologi

### 4.1 Wajib dipakai

| Komponen | Pilihan | Alasan |
| --- | --- | --- |
| Framework | Laravel 12, PHP 8.3 | Sudah terpasang di mesin pemilik proyek |
| Database | MySQL (dari Laragon) | Umum untuk aplikasi toko; proyek awal memakai SQLite, ganti lewat `.env` |
| Templating | Blade | Frontend dan backend satu proyek (MVC), paling mudah dipahami |
| CSS | Tailwind CSS (ikut Breeze) | Styling cepat, responsif, tanpa menulis banyak CSS |
| JavaScript | Alpine.js (ikut Breeze) + JavaScript biasa seperlunya | Cukup untuk dropdown, modal, tombol tambah/kurang jumlah, dan memanggil Snap |
| Autentikasi | Laravel Breeze, stack Blade | Menyediakan register, login, lupa password, reset password, dan profil dengan cepat |
| Grafik dashboard | Chart.js (`npm install chart.js`) | Satu grafik penjualan sederhana |
| Payment gateway | Midtrans Snap lewat paket resmi `midtrans/midtrans-php` | Satu integrasi mencakup QRIS, transfer bank/virtual account, dan e-wallet |
| Pengujian | PHPUnit (bawaan Laravel) | Feature test untuk aturan bisnis |
| Format kode | Laravel Pint (bawaan) | Gaya kode seragam |

Catatan Breeze: dokumentasi resmi Laravel 12 sekarang menyarankan starter kit baru (React, Vue, Livewire), dan Breeze tidak lagi mendapat fitur baru. Breeze tetap berfungsi di Laravel 12 dan dipilih di sini karena hanya memakai Blade, Tailwind, dan Alpine. Jangan ganti ke starter kit lain.

Catatan DANA: pastikan DANA muncul sebagai pilihan di akun sandbox Midtrans. Jika tidak tersedia, ganti implementasi gateway ke Xendit dengan hanya menulis kelas baru yang memenuhi `PaymentGateway` (bagian 11.1). Jangan mengubah bagian lain aplikasi.

### 4.2 Dilarang dipakai (tanpa persetujuan)

Vue, React, Inertia, Livewire, jQuery, Bootstrap, Spatie Permission, paket keranjang pihak ketiga, paket admin panel (Filament, Nova, dan sejenisnya). Alasannya: menambah kerumitan yang tidak diperlukan untuk cakupan ini.

### 4.3 Paket tambahan yang diizinkan

Hanya `laravel/breeze` (dev), `midtrans/midtrans-php`, dan `chart.js` (npm). Paket lain butuh alasan tertulis di bagian "Catatan agent" pada akhir dokumen ini.

## 5. Aturan kerja untuk agent

1. Kerjakan satu milestone sekali jalan, urut dari M0. Setiap milestone selesai bila semua butir "Selesai bila" terpenuhi dan `php artisan test` hijau.
2. Jangan menebak. Jika ada hal yang tidak diatur dokumen ini, ambil keputusan paling sederhana dan catat di bagian "Catatan agent" di akhir dokumen.
3. Jangan mengubah skema database (bagian 7) tanpa memperbarui dokumen ini dan memberi tahu pemilik proyek.
4. Harga, stok, dan total selalu dihitung di server dari database. Jangan pernah memercayai angka dari browser.
5. Semua teks yang tampil ke pengguna berbahasa Indonesia. Kode (nama class, method, variabel) memakai nama domain pada bagian 7 dan 8, serta istilah Laravel standar dalam bahasa Inggris.
6. Gunakan Form Request untuk validasi, Policy untuk otorisasi, dan Service class untuk logika bisnis yang melibatkan banyak tabel. Controller tetap tipis.
7. Sebelum menyatakan selesai: jalankan `php artisan test` dan `./vendor/bin/pint`.
8. Jangan menaruh kunci rahasia, sandi, atau token di kode atau di Git. Semua lewat `.env`; `.env.example` hanya berisi nama variabel dan nilai contoh.
9. Gunakan Git: satu commit per tugas kecil, pesan commit dalam bahasa Indonesia yang jelas.

## 6. Struktur folder yang diharapkan

```
app/
  Console/Commands/          PesananKedaluwarsa.php, PesananSelesaiOtomatis.php, SimulasiBayar.php
  Enums/                     StatusPesanan, StatusPembayaran, MetodeBayar, LayananKurir,
                             StatusKirim, JenisKomplain, StatusKomplain
  Http/
    Controllers/             KatalogController, KeranjangController, CheckoutController,
                             PesananController, AlamatController, UlasanController,
                             KomplainController, MidtransWebhookController
    Controllers/Admin/       DashboardController, BuahController, KategoriController,
                             PesananController, KomplainController, UlasanController
    Middleware/              EnsureUserIsAdmin.php
    Requests/                satu Form Request per aksi yang menerima input
  Models/                    User, Alamat, Kategori, Buah, Keranjang, Pesanan, DetailPesanan,
                             Pengiriman, Pembayaran, Ulasan, Komplain
  Policies/                  PesananPolicy, AlamatPolicy, KomplainPolicy
  Services/
    CheckoutService.php      membuat pesanan dalam satu transaksi database
    StokService.php          kurangi dan kembalikan stok (idempoten)
    PembayaranService.php    memetakan status gateway ke status aplikasi
    LaporanService.php       angka dan data grafik dashboard
    Payment/PaymentGateway.php (interface), Payment/MidtransGateway.php
  Support/helpers.php        rupiah(int): string
config/toko.php              ongkir, batas bayar, ambang stok menipis, batas selesai otomatis
resources/views/
  layouts/                   app.blade.php (publik dan pelanggan), admin.blade.php
  katalog/ keranjang/ checkout/ pesanan/ alamat/ ulasan/ komplain/
  admin/ (dashboard, buah, kategori, pesanan, komplain, ulasan)
routes/web.php               semua route; routes/auth.php dari Breeze
routes/console.php           jadwal perintah terjadwal
database/{migrations,factories,seeders}
tests/Feature/
```

## 7. Model data

Basis data: MySQL, engine InnoDB, charset `utf8mb4`. Uang disimpan sebagai bilangan bulat Rupiah (`unsignedInteger`), tanpa desimal. Semua tabel punya `created_at` dan `updated_at` kecuali dinyatakan lain.

Catatan penyesuaian dari ERD: tabel `users` memakai kolom `name` (bawaan Breeze) sebagai pengganti `nama`, dan `no_hp`. Tabel `pesanan` menambah kolom `alamat_teks` (salinan alamat saat checkout). Kolom `metode` pada `pembayaran` hanya bernilai `online` atau `cod`; jenis kanal (QRIS, bank, e-wallet) disimpan di kolom `channel`.

### 7.1 Tabel

**users** (bawaan Breeze, tambahkan lewat migration baru)

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id, name, email, password, remember_token | bawaan Laravel | `email` unik |
| no_hp | string(20) | nullable |
| role | string(20) | `admin` atau `customer`, default `customer` |

Tabel `password_reset_tokens` dan `sessions` memakai bawaan Laravel.

**alamat** (soft delete)

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| user_id | foreignId | FK users, cascade |
| penerima | string(100) | wajib |
| no_hp | string(20) | wajib |
| alamat_lengkap | text | wajib |
| kota | string(100) | wajib |
| kode_pos | string(10) | nullable |
| is_utama | boolean | default false; hanya satu utama per pengguna |

**kategori**

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| nama | string(100) | unik |

**buah** (soft delete)

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| kategori_id | foreignId | FK kategori, restrict |
| nama | string(150) | wajib |
| slug | string(160) | unik, dibuat dari nama |
| deskripsi | text | nullable |
| harga | unsignedInteger | Rupiah per satuan, lebih dari 0 |
| satuan | string(20) | default `kg` (contoh: kg, pack, buah) |
| stok | unsignedInteger | default 0 |
| foto | string | nullable, path di disk `public` |
| tampil | boolean | default true; false = disembunyikan dari web |

Indeks: `(tampil, kategori_id)`.

**keranjang**

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| user_id | foreignId | FK users, cascade |
| buah_id | foreignId | FK buah, cascade |
| jumlah | unsignedSmallInteger | minimal 1 |

Unik: `(user_id, buah_id)`.

**pesanan**

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| kode | string(24) | unik, format `TB-YYYYMMDD-XXXXXX` (X = huruf besar atau angka acak) |
| user_id | foreignId | FK users, restrict |
| alamat_id | foreignId nullable | FK alamat, nullOnDelete |
| alamat_teks | text | salinan penerima, no HP, alamat, kota saat checkout |
| status | string(30) | enum `StatusPesanan` (7.2) |
| subtotal | unsignedInteger | jumlah harga semua item |
| total | unsignedInteger | subtotal + ongkir |
| catatan | text | nullable |
| batas_bayar | timestamp | nullable; terisi hanya untuk pesanan online |
| selesai_pada | timestamp | nullable |

Indeks: `(user_id, status)`, `(status, created_at)`.

**detail_pesanan**

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| pesanan_id | foreignId | FK pesanan, cascade |
| buah_id | foreignId | FK buah, restrict |
| nama_buah | string(150) | salinan nama saat checkout |
| satuan | string(20) | salinan satuan |
| jumlah | unsignedSmallInteger | minimal 1 |
| harga_satuan | unsignedInteger | salinan harga saat checkout |

**pengiriman** (satu per pesanan)

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| pesanan_id | foreignId | FK pesanan, cascade, unik |
| layanan | string(20) | `maxim` atau `grab` |
| ongkir | unsignedInteger | dari `config/toko.php` saat checkout |
| status_kirim | string(30) | enum `StatusKirim` (7.2), default `belum_dipesan` |
| no_referensi | string(100) | nullable; kode order dari aplikasi kurir, diisi admin |
| catatan_kurir | text | nullable |
| dikirim_pada | timestamp | nullable |
| diterima_pada | timestamp | nullable |

**pembayaran** (satu per pesanan)

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| pesanan_id | foreignId | FK pesanan, cascade, unik |
| metode | string(10) | `online` atau `cod` |
| channel | string(50) | nullable; diisi dari `payment_type` gateway (contoh: qris, bank_transfer, gopay) |
| jumlah | unsignedInteger | sama dengan `pesanan.total` |
| status | string(20) | enum `StatusPembayaran` (7.2), default `belum_dibayar` |
| referensi_gateway | string(100) | nullable; ID transaksi dari gateway |
| snap_token | string | nullable |
| dibayar_pada | timestamp | nullable |

**ulasan**

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| detail_id | foreignId | FK detail_pesanan, cascade, unik (satu ulasan per item pesanan) |
| rating | unsignedTinyInteger | 1 sampai 5 |
| komentar | text | nullable, maksimal 1000 karakter |
| tampil | boolean | default true; admin bisa menyembunyikan |

**komplain**

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigIncrements | PK |
| pesanan_id | foreignId | FK pesanan, cascade |
| jenis | string(30) | enum `JenisKomplain` |
| deskripsi | text | wajib, 10 sampai 2000 karakter |
| foto_bukti | string | nullable, path di disk `public` |
| status | string(20) | enum `StatusKomplain`, default `baru` |
| tanggapan | text | nullable |
| ditanggapi_pada | timestamp | nullable |

### 7.2 Enum (PHP backed enum, nilai string)

| Enum | Nilai |
| --- | --- |
| `StatusPesanan` | `menunggu_pembayaran`, `diproses`, `dikirim`, `selesai`, `dibatalkan`, `dikomplain` |
| `StatusPembayaran` | `belum_dibayar`, `lunas`, `kedaluwarsa`, `gagal`, `dibatalkan` |
| `MetodeBayar` | `online`, `cod` |
| `LayananKurir` | `maxim`, `grab` |
| `StatusKirim` | `belum_dipesan`, `kurir_dipesan`, `dalam_perjalanan`, `terkirim` |
| `JenisKomplain` | `kualitas_buah`, `jumlah_kurang`, `pengiriman`, `lainnya` |
| `StatusKomplain` | `baru`, `diproses`, `selesai`, `ditolak` |

Setiap enum punya method `label()` yang mengembalikan teks Indonesia (contoh: `menunggu_pembayaran` menjadi "Menunggu pembayaran").

### 7.3 Relasi Eloquent

- `User` hasMany `Alamat`, `Keranjang`, `Pesanan`.
- `Kategori` hasMany `Buah`. `Buah` belongsTo `Kategori`.
- `Buah` hasManyThrough `Ulasan` lewat `DetailPesanan` (`hasManyThrough(Ulasan::class, DetailPesanan::class, 'buah_id', 'detail_id')`). Dipakai untuk rata-rata bintang: `withAvg(['ulasan' => fn ($q) => $q->where('tampil', true)], 'rating')` dan `withCount` yang sama.
- `Pesanan` belongsTo `User`, `Alamat`; hasMany `DetailPesanan`, `Komplain`; hasOne `Pengiriman`, `Pembayaran`.
- `DetailPesanan` belongsTo `Pesanan`, `Buah`; hasOne `Ulasan` (foreign key `detail_id`).
- Beri nama tabel eksplisit pada model dengan nama tabel non-plural: `protected $table = 'alamat'` dan seterusnya untuk `kategori`, `buah`, `keranjang`, `pesanan`, `detail_pesanan`, `pengiriman`, `pembayaran`, `ulasan`, `komplain`.

## 8. Aturan bisnis

### 8.1 Stok

1. Stok berkurang saat pesanan dibuat (checkout), bukan saat dibayar.
2. Checkout berjalan dalam satu `DB::transaction`. Baris `buah` yang dibeli dikunci dengan `lockForUpdate()`, stok dicek, lalu dikurangi. Jika ada stok yang kurang, seluruh transaksi dibatalkan dan pelanggan diberi pesan yang menyebut buah mana yang kurang.
3. Stok dikembalikan tepat satu kali saat pesanan menjadi `dibatalkan`. Implementasi harus idempoten: memanggil pembatalan dua kali tidak boleh menambah stok dua kali.
4. Buah dengan `tampil = false` atau `stok = 0` tidak bisa dimasukkan ke keranjang atau dibeli. Buah `stok = 0` tetap terlihat di katalog dengan label "Stok habis" (jika `tampil = true`).

### 8.2 Status pesanan dan transisi yang sah

| Dari | Ke | Dipicu oleh | Syarat |
| --- | --- | --- | --- |
| (baru, online) | `menunggu_pembayaran` | Checkout | `batas_bayar` = sekarang + 24 jam (`config('toko.batas_bayar_jam')`) |
| (baru, COD) | `diproses` | Checkout | Pembayaran tetap `belum_dibayar` |
| `menunggu_pembayaran` | `diproses` | Webhook gateway | Pembayaran `lunas` |
| `menunggu_pembayaran` | `dibatalkan` | Pelanggan, atau perintah terjadwal saat lewat `batas_bayar` | Stok dikembalikan; pembayaran menjadi `dibatalkan` atau `kedaluwarsa` |
| `diproses` | `dikirim` | Admin | `pengiriman.status_kirim` menjadi `dalam_perjalanan`, `dikirim_pada` diisi |
| `diproses` | `dibatalkan` | Admin | Stok dikembalikan; jika sudah lunas, catat kebutuhan refund manual di `catatan` (refund otomatis di luar cakupan) |
| `dikirim` | `selesai` | Pelanggan menekan "Pesanan diterima", atau perintah terjadwal 3 hari setelah `dikirim_pada` (`config('toko.selesai_otomatis_hari')`) | `selesai_pada` dan `diterima_pada` diisi |
| `dikirim` atau `selesai` | `dikomplain` | Pelanggan mengajukan komplain | Tidak ada komplain lain yang masih `baru` atau `diproses` |
| `dikomplain` | `selesai` | Admin menutup komplain (status komplain `selesai` atau `ditolak`) | Jika `selesai_pada` kosong, isi sekarang |

Semua transisi lain ditolak (HTTP 403 atau pesan galat). Logika transisi ditaruh di satu tempat (method pada model `Pesanan` atau service), bukan tersebar di controller.

### 8.3 Pembayaran

- `online`: pelanggan membayar lewat Midtrans Snap (bagian 11). Status pembayaran mengikuti webhook.
- `cod`: pembayaran tetap `belum_dibayar` sampai admin menekan "Tandai lunas" setelah buah diterima; aksi ini hanya boleh jika status pesanan `dikirim` atau `selesai`.
- Penjualan (untuk dashboard) = pesanan yang pembayarannya berstatus `lunas`.

### 8.4 Pengiriman

- Pelanggan memilih `maxim` atau `grab` saat checkout. Ongkir diambil dari `config/toko.php` (`ongkir.maxim`, `ongkir.grab`), bukan dari input pengguna. Nilai awal: Maxim 10000, Grab 12000 (placeholder; pemilik proyek menggantinya).
- Admin memesan kurir secara manual, lalu mengisi `no_referensi` dan mengubah `status_kirim` di halaman detail pesanan.

### 8.5 Ulasan

- Hanya pemilik pesanan yang boleh menulis, hanya jika `pesanan.status = selesai`, hanya satu ulasan per `detail_pesanan`, dan tidak bisa diubah setelah dikirim.
- Ulasan yang `tampil = false` tidak dihitung dalam rata-rata dan tidak ditampilkan.

### 8.6 Komplain

- Hanya pemilik pesanan, hanya jika status `dikirim` atau `selesai`, dan tidak ada komplain terbuka (`baru` atau `diproses`) pada pesanan yang sama.
- Foto bukti opsional.

### 8.7 Akun

- Pelanggan mendaftar sendiri (role `customer`). Admin hanya dibuat lewat seeder; tidak ada halaman untuk membuat admin.
- Halaman profil hanya mengubah nama, email, no HP, dan sandi. Hapus fitur "hapus akun" bawaan Breeze.

## 9. Kebutuhan fungsional dan kriteria penerimaan

Setiap butir adalah kriteria yang harus bisa diuji.

### Katalog (F01, F02), pengunjung dan pelanggan

**F01 Daftar buah** · `GET /` dan `GET /buah`
- Menampilkan hanya buah `tampil = true`, 12 per halaman.
- Pencarian `?q=` pada nama, filter `?kategori=` (slug atau ID), urutan `?urut=` (terbaru, harga termurah, harga termahal).
- Setiap kartu menampilkan foto, nama, harga per satuan, stok tersisa (atau "Stok habis"), dan rata-rata bintang beserta jumlah ulasan.

**F02 Detail buah** · `GET /buah/{slug}`
- Menampilkan semua info buah, stok tersisa, rata-rata bintang, dan daftar ulasan yang `tampil = true` (nama pelanggan, bintang, komentar, tanggal), 10 per halaman.
- Tombol "Tambah ke keranjang" dengan input jumlah (1 sampai stok). Pengunjung yang belum login diarahkan ke halaman login lalu dikembalikan ke halaman buah itu.
- Buah dengan `tampil = false` mengembalikan 404.

### Akun (F03, F04, F05)

**F03 Daftar dan masuk** · bawaan Breeze (`/register`, `/login`, `/logout`)
- Pendaftar baru berperan `customer`. Setelah login: pelanggan ke `/`, admin ke `/admin`.

**F04 Lupa password** · bawaan Breeze (`/forgot-password`, `/reset-password/{token}`)
- Tautan reset dikirim ke email. Saat pengembangan `MAIL_MAILER=log` (tautan terbaca di `storage/logs/laravel.log`).
- Pesan galat tidak boleh membocorkan apakah email terdaftar atau tidak.

**F05 Profil** · `GET/PATCH /profile`, `PUT /password`
- Ubah nama, email, no HP. Ganti sandi wajib mengisi sandi lama; sandi baru minimal 8 karakter.
- Kelola alamat di `/alamat` (daftar, tambah, ubah, hapus, jadikan utama). Alamat milik pengguna lain mengembalikan 403.

### Keranjang dan checkout (F06, F07)

**F06 Keranjang** · `/keranjang` (wajib login, role `customer`)
- Tambah (`POST`), ubah jumlah (`PATCH`), hapus (`DELETE`), kosongkan. Menambah buah yang sudah ada menjumlahkan `jumlah` (tidak membuat baris baru).
- Jumlah tidak boleh melebihi stok. Subtotal dihitung server dari harga saat ini.
- Ikon keranjang di header menampilkan jumlah item.

**F07 Checkout** · `GET /checkout`, `POST /checkout`
- Ditolak jika keranjang kosong atau pengguna belum punya alamat (arahkan ke `/alamat/create`).
- Pelanggan memilih alamat, layanan antar (`maxim` atau `grab`), metode bayar (`online` atau `cod`), dan catatan opsional.
- Ringkasan menampilkan item, subtotal, ongkir, dan total.
- Submit memanggil `CheckoutService` (aturan 8.1 dan 8.2): membuat `pesanan`, `detail_pesanan`, `pengiriman`, `pembayaran`, mengurangi stok, dan mengosongkan keranjang dalam satu transaksi.
- Berhasil: redirect ke `/pesanan/{kode}`. Gagal karena stok: kembali ke keranjang dengan pesan.

### Pembayaran dan pesanan (F08, F09, F10)

**F08 Bayar** · `POST /pesanan/{kode}/bayar` (JSON)
- Hanya pemilik, hanya pesanan `menunggu_pembayaran` bermetode `online`. Mengembalikan `snap_token` (bagian 11).
- Halaman detail pesanan memuat `snap.js` dan membuka popup pembayaran saat tombol "Bayar sekarang" ditekan.

**F09 Lacak pesanan** · `GET /pesanan`, `GET /pesanan/{kode}`
- Daftar pesanan milik sendiri, terbaru di atas, 10 per halaman, filter status.
- Detail menampilkan item, alamat, layanan antar, status pesanan, status pembayaran, status pengiriman, nomor referensi kurir, dan batas bayar (jika ada).
- Pesanan milik pengguna lain mengembalikan 403.

**F10 Konfirmasi diterima** · `POST /pesanan/{kode}/selesai`
- Hanya pemilik, hanya status `dikirim`. Juga tersedia `POST /pesanan/{kode}/batal` untuk status `menunggu_pembayaran`.

### Ulasan dan komplain (F11, F12)

**F11 Ulasan** · `POST /detail-pesanan/{detail}/ulasan`
- Aturan 8.5. Formulir: bintang 1 sampai 5 (wajib) dan komentar (opsional), muncul di halaman detail pesanan yang berstatus `selesai`.

**F12 Komplain** · `GET/POST /pesanan/{kode}/komplain`
- Aturan 8.6. Formulir: jenis, deskripsi, foto bukti (jpg, png, webp, maksimal 2 MB).
- Pelanggan melihat status dan tanggapan admin di halaman detail pesanan.

### Admin (F13 sampai F18), semua di bawah `/admin` dengan middleware `auth` dan `admin`

**F13 Dashboard** · `GET /admin`
- Kartu: omzet hari ini, omzet bulan ini, jumlah pesanan per status, jumlah komplain baru.
- Grafik batang penjualan harian 30 hari terakhir (Chart.js, data dari `LaporanService`).
- Tabel 5 buah terlaris (jumlah terjual dari pesanan yang pembayarannya `lunas`) dan daftar buah dengan stok kurang dari atau sama dengan `config('toko.stok_menipis')` (nilai awal 5).
- Filter periode (7 hari, 30 hari, bulan ini) memengaruhi grafik dan buah terlaris. Definisi penjualan ada di 8.3.

**F14 Kelola buah dan kategori** · resource `/admin/buah` dan `/admin/kategori`
- Daftar buah dengan pencarian, filter kategori, dan penanda tampil/sembunyi, stok, harga.
- Tambah dan ubah: nama, kategori, deskripsi, harga, satuan, stok, foto (jpg, png, webp, maksimal 2 MB), tampil.
- Tombol cepat "Tampil/Sembunyikan" langsung dari daftar.
- Hapus memakai soft delete. Kategori yang masih punya buah tidak boleh dihapus.

**F15 Stok** · bagian dari form buah dan aksi cepat di daftar
- Ubah stok langsung dari daftar (`PATCH /admin/buah/{buah}/stok`).

**F16 Pesanan** · `GET /admin/pesanan`, `GET /admin/pesanan/{kode}`
- Daftar dengan filter status, metode bayar, rentang tanggal, dan pencarian kode atau nama pelanggan.
- Detail menyediakan aksi sesuai tabel transisi 8.2: proses ke dikirim, batalkan, ubah `status_kirim`, isi `no_referensi` dan `catatan_kurir`, serta "Tandai lunas" untuk COD (aturan 8.3). Aksi yang tidak sah tidak ditampilkan dan ditolak di server.

**F17 Komplain** · `GET /admin/komplain`, `GET/PATCH /admin/komplain/{komplain}`
- Daftar dengan filter status. Admin mengubah status dan mengisi tanggapan. Menutup komplain (`selesai` atau `ditolak`) menjalankan transisi pesanan `dikomplain` menjadi `selesai` (8.2).

**F18 Ulasan** · `GET /admin/ulasan`, `PATCH /admin/ulasan/{ulasan}`
- Daftar semua ulasan, tombol sembunyikan atau tampilkan (`tampil`).

## 10. Daftar route

Nama route memakai bahasa Indonesia seperti di bawah. Middleware `auth` dan `customer` berarti pengguna login berperan pelanggan (admin yang membuka halaman pelanggan diarahkan ke `/admin`).

| Method | URL | Nama route | Controller@method | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/` | `beranda` | KatalogController@index | publik |
| GET | `/buah` | `katalog.index` | KatalogController@index | publik |
| GET | `/buah/{buah:slug}` | `katalog.show` | KatalogController@show | publik |
| GET/PATCH | `/profile` | `profile.*` | bawaan Breeze (hapus aksi hapus akun) | auth |
| resource | `/alamat` | `alamat.*` | AlamatController | auth, customer |
| GET | `/keranjang` | `keranjang.index` | KeranjangController@index | auth, customer |
| POST | `/keranjang` | `keranjang.store` | KeranjangController@store | auth, customer |
| PATCH | `/keranjang/{keranjang}` | `keranjang.update` | KeranjangController@update | auth, customer |
| DELETE | `/keranjang/{keranjang}` | `keranjang.destroy` | KeranjangController@destroy | auth, customer |
| GET | `/checkout` | `checkout.create` | CheckoutController@create | auth, customer |
| POST | `/checkout` | `checkout.store` | CheckoutController@store | auth, customer |
| GET | `/pesanan` | `pesanan.index` | PesananController@index | auth, customer |
| GET | `/pesanan/{pesanan:kode}` | `pesanan.show` | PesananController@show | auth, customer |
| POST | `/pesanan/{pesanan:kode}/bayar` | `pesanan.bayar` | PesananController@bayar | auth, customer |
| POST | `/pesanan/{pesanan:kode}/batal` | `pesanan.batal` | PesananController@batal | auth, customer |
| POST | `/pesanan/{pesanan:kode}/selesai` | `pesanan.selesai` | PesananController@selesai | auth, customer |
| POST | `/detail-pesanan/{detail}/ulasan` | `ulasan.store` | UlasanController@store | auth, customer |
| GET/POST | `/pesanan/{pesanan:kode}/komplain` | `komplain.create` / `komplain.store` | KomplainController | auth, customer |
| POST | `/midtrans/notification` | `midtrans.notifikasi` | MidtransWebhookController@__invoke | publik, bebas CSRF |
| GET | `/admin` | `admin.dashboard` | Admin\DashboardController@index | auth, admin |
| resource | `/admin/buah` | `admin.buah.*` | Admin\BuahController | auth, admin |
| PATCH | `/admin/buah/{buah}/stok` | `admin.buah.stok` | Admin\BuahController@stok | auth, admin |
| PATCH | `/admin/buah/{buah}/tampil` | `admin.buah.tampil` | Admin\BuahController@tampil | auth, admin |
| resource | `/admin/kategori` | `admin.kategori.*` | Admin\KategoriController | auth, admin |
| GET | `/admin/pesanan` | `admin.pesanan.index` | Admin\PesananController@index | auth, admin |
| GET | `/admin/pesanan/{pesanan:kode}` | `admin.pesanan.show` | Admin\PesananController@show | auth, admin |
| PATCH | `/admin/pesanan/{pesanan:kode}` | `admin.pesanan.update` | Admin\PesananController@update | auth, admin |
| GET/PATCH | `/admin/komplain`, `/admin/komplain/{komplain}` | `admin.komplain.*` | Admin\KomplainController | auth, admin |
| GET/PATCH | `/admin/ulasan`, `/admin/ulasan/{ulasan}` | `admin.ulasan.*` | Admin\UlasanController | auth, admin |

Pendaftaran middleware di `bootstrap/app.php`: alias `admin` ke `EnsureUserIsAdmin`, alias `customer` ke middleware yang mengarahkan admin ke `/admin`, dan `validateCsrfTokens(except: ['midtrans/notification'])`.

## 11. Pembayaran online (Midtrans Snap)

### 11.1 Struktur kode

`App\Services\Payment\PaymentGateway` (interface) dengan method:
- `buatTransaksi(Pesanan $pesanan): string` mengembalikan token pembayaran.
- `verifikasiNotifikasi(array $payload): bool`.

`MidtransGateway` mengimplementasikannya memakai `midtrans/midtrans-php`. Binding ke interface ada di service provider, supaya gateway bisa diganti dan dipalsukan saat pengujian.

### 11.2 Membuat transaksi

1. Atur `\Midtrans\Config::$serverKey`, `$isProduction`, `$isSanitized = true`, `$is3ds = true` dari `config/services.php` (yang membaca `.env`).
2. Parameter ke `\Midtrans\Snap::getSnapToken()`:
   - `transaction_details`: `order_id` = `pesanan.kode`, `gross_amount` = `pesanan.total`.
   - `item_details`: satu baris per `detail_pesanan` (id, price, quantity, name) ditambah satu baris "Ongkos kirim". Jumlah semua `price × quantity` harus sama dengan `gross_amount`.
   - `customer_details`: nama, email, no HP pelanggan.
   - `expiry`: `unit = hours`, `duration` = `config('toko.batas_bayar_jam')`.
3. Simpan token di `pembayaran.snap_token`. Jika token sudah ada dan pesanan belum kedaluwarsa, pakai ulang.

### 11.3 Sisi browser

Halaman detail pesanan memuat `https://app.sandbox.midtrans.com/snap/snap.js` (URL produksi saat `MIDTRANS_IS_PRODUCTION=true`) dengan atribut `data-client-key`. Tombol "Bayar sekarang" memanggil `POST /pesanan/{kode}/bayar`, lalu `snap.pay(token)`. Pada callback `onSuccess`, `onPending`, dan `onClose`, muat ulang halaman detail. Status final hanya berasal dari webhook, bukan dari callback browser.

### 11.4 Webhook `POST /midtrans/notification`

1. Verifikasi `signature_key` = `sha512(order_id + status_code + gross_amount + serverKey)`. Jika tidak cocok, balas 403 dan jangan ubah data.
2. Cari pesanan dari `order_id` = `kode`. Jika tidak ada, balas 404.
3. Cocokkan `gross_amount` dengan `pesanan.total`. Jika berbeda, abaikan dan catat di log.
4. Petakan `transaction_status`:

| transaction_status | Tindakan |
| --- | --- |
| `capture` (fraud_status `accept`) atau `settlement` | Pembayaran `lunas`, `dibayar_pada` = sekarang, isi `channel` dari `payment_type` dan `referensi_gateway` dari `transaction_id`; pesanan `diproses` |
| `pending` | Tidak ada perubahan status; simpan `channel` jika ada |
| `expire` | Pembayaran `kedaluwarsa`; pesanan `dibatalkan`; kembalikan stok |
| `cancel` atau `deny` | Pembayaran `gagal`; pesanan `dibatalkan`; kembalikan stok |

5. Idempoten: notifikasi yang sama atau terlambat tidak boleh mengubah pesanan yang sudah `diproses` atau lebih lanjut, dan tidak boleh mengembalikan stok dua kali.
6. Balas HTTP 200 dengan isi ringkas bila berhasil diproses.

### 11.5 Pengembangan lokal

Webhook membutuhkan alamat publik. Dua cara, keduanya wajib tersedia:
- Gunakan tunnel (ngrok atau cloudflared) dan isi URL notifikasi di dashboard Midtrans sandbox.
- Perintah `php artisan toko:simulasi-bayar {kode}` yang hanya berjalan saat `APP_ENV=local`: menandai pembayaran `lunas` dan pesanan `diproses` lewat `PembayaranService`, tanpa gateway.

## 12. Perintah terjadwal

Didaftarkan di `routes/console.php` (Laravel 12). Saat lokal jalankan `php artisan schedule:work`.

| Perintah | Jadwal | Fungsi |
| --- | --- | --- |
| `pesanan:kedaluwarsa` | setiap 5 menit | Pesanan `menunggu_pembayaran` dengan `batas_bayar` terlewat menjadi `dibatalkan`, pembayaran `kedaluwarsa`, stok kembali |
| `pesanan:selesai-otomatis` | harian | Pesanan `dikirim` yang `dikirim_pada`-nya lebih dari `config('toko.selesai_otomatis_hari')` hari lalu menjadi `selesai` |

## 13. Keamanan dan kualitas

- Otorisasi: setiap akses ke pesanan, alamat, komplain, dan ulasan milik pelanggan diperiksa lewat Policy. Admin tidak memakai halaman pelanggan.
- Validasi: semua input lewat Form Request. Nilai `layanan` dan `metode` divalidasi terhadap enum.
- Mass assignment: isi `$fillable` secara eksplisit; `role` tidak boleh ada di `$fillable` dan tidak boleh bisa diubah lewat form profil.
- Unggah gambar: hanya jpg, jpeg, png, webp; maksimal 2 MB; simpan di disk `public` dengan nama acak (`store()`), jalankan `php artisan storage:link`. Hapus file lama saat diganti atau dihapus.
- CSRF aktif di semua form; satu-satunya pengecualian adalah webhook Midtrans.
- Batas percobaan login memakai bawaan Breeze. Beri `throttle:30,1` pada `POST /midtrans/notification`.
- Hindari N+1: pakai `with()` dan `withCount()`/`withAvg()` pada daftar. Semua daftar memakai pagination.
- Uang selalu integer. Tampilkan lewat helper `rupiah(int $angka): string` (contoh: `Rp 18.000`).
- Setiap aksi yang mengubah beberapa tabel memakai `DB::transaction`.
- Log galat webhook dan pembayaran ke `storage/logs`; jangan mencatat kunci atau token.

## 14. Antarmuka

- Mobile-first dan responsif (pelanggan kemungkinan besar memakai ponsel). Aturan lengkap kompatibilitas perangkat ada di bagian 14.2 dan wajib dipenuhi.
- Layout publik: header (logo, pencarian, ikon keranjang dengan jumlah, menu masuk atau akun), konten, footer.
- Layout admin: sidebar (Dashboard, Buah, Kategori, Pesanan, Komplain, Ulasan), konten.
- Warna, font, dan gaya mengikuti bagian 14.1; gunakan kelas Tailwind, hindari CSS kustom kecuali perlu.
- Setiap halaman daftar punya keadaan kosong yang jelas ("Belum ada pesanan"). Setiap formulir menampilkan pesan galat per kolom dan pesan sukses (flash message).
- Label status memakai badge berwarna: hijau (lunas, selesai), kuning (menunggu, diproses), biru (dikirim), merah (dibatalkan, kedaluwarsa, gagal), oranye (dikomplain).
- Bintang ulasan ditampilkan sebagai ikon bintang 1 sampai 5, dan angka rata-rata satu desimal.
- Gambar buah memakai `loading="lazy"`; jika tidak ada foto, tampilkan gambar pengganti.
- Tanggal dalam format `20 Des 2026, 14:30` zona waktu `Asia/Makassar` (Gorontalo, WITA); atur `APP_TIMEZONE=Asia/Makassar`.

### 14.1 Font dan palet warna (wajib diikuti)

Tema: segar, hangat, dan bersih, seperti pasar buah. Hijau daun sebagai warna utama, oranye jeruk sebagai aksen, latar krem hangat.

**Font** (dua keluarga saja, dimuat dari Bunny Fonts seperti bawaan Breeze, tanpa paket tambahan):

| Peran | Font | Bobot | Dipakai untuk |
| --- | --- | --- | --- |
| Judul | Fraunces | 600, 700 | Judul halaman, nama toko, judul bagian beranda, harga besar |
| Isi | Plus Jakarta Sans | 400, 500, 600, 700 | Semua teks lain: menu, tombol, formulir, tabel, admin |

Pasang di `resources/views/layouts/app.blade.php`, `admin.blade.php`, dan layout tamu Breeze:

```html
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=fraunces:600,700|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
```

Skala ukuran (kelas Tailwind): judul halaman `font-heading text-3xl md:text-4xl`, judul bagian `font-heading text-2xl`, teks isi `text-base` (minimal 16 px di ponsel), keterangan kecil `text-sm text-ink-muted`. Angka harga memakai `font-semibold`. Panel admin boleh memakai Plus Jakarta Sans saja untuk judul agar padat.

**Palet warna** (nama di Tailwind, daftarkan di `tailwind.config.js` pada `theme.extend`):

| Token | Hex | Dipakai untuk |
| --- | --- | --- |
| `primary-50` | `#F1FAF1` | Latar lembut, hover baris tabel |
| `primary-100` | `#DCF3DD` | Latar badge sukses, bagian pilihan |
| `primary-500` | `#34A043` | Ikon, garis aktif |
| `primary-600` | `#25832F` | **Warna utama**: tombol utama, tautan, header |
| `primary-700` | `#206828` | Hover tombol utama |
| `primary-900` | `#1A4520` | Footer, sidebar admin |
| `accent-100` | `#FFEBD4` | Latar sorotan, label "Stok menipis" |
| `accent-500` | `#FF6D12` | **Aksen jeruk**: label promo, badge keranjang, tombol sekunder |
| `accent-700` | `#C73E07` | Hover aksen, teks aksen di atas latar terang |
| `berry-600` | `#D6264A` | Hapus, galat, status batal (merah stroberi) |
| `star` | `#F5B50A` | Ikon bintang ulasan |
| `cream` | `#FFFBF2` | Latar halaman (ganti putih polos) |
| `surface` | `#FFFFFF` | Kartu, formulir, modal |
| `ink` | `#1F2A1F` | Teks utama |
| `ink-muted` | `#5B6B5B` | Teks sekunder |
| `line` | `#E7E5DA` | Garis tepi dan pemisah |

Konfigurasi:

```js
// tailwind.config.js
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
        heading: ['Fraunces', ...defaultTheme.fontFamily.serif],
      },
      colors: {
        primary: {
          50: '#F1FAF1', 100: '#DCF3DD', 200: '#BBE6BE', 300: '#8DD293', 400: '#5AB863',
          500: '#34A043', 600: '#25832F', 700: '#206828', 800: '#1E5324', 900: '#1A4520',
        },
        accent: { 100: '#FFEBD4', 500: '#FF6D12', 700: '#C73E07' },
        berry: { 600: '#D6264A' },
        star: '#F5B50A',
        cream: '#FFFBF2',
        ink: { DEFAULT: '#1F2A1F', muted: '#5B6B5B' },
        line: '#E7E5DA',
      },
    },
  },
  plugins: [forms],
};
```

Aturan pemakaian:
1. Latar halaman `bg-cream text-ink`; kartu `bg-white border border-line rounded-2xl shadow-sm`; sudut membulat (`rounded-xl` atau `rounded-2xl`) di seluruh situs.
2. Tombol utama: `bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl px-5 py-2.5`. Tombol sekunder: `bg-accent-500 text-white` hanya untuk ajakan penting (misalnya "Bayar sekarang") dengan teks tebal berukuran minimal `text-base`. Tombol hapus: `bg-berry-600 text-white`. Satu halaman cukup satu tombol utama yang menonjol.
3. Badge status (menggantikan daftar warna di bagian 14): lunas dan selesai `bg-primary-100 text-primary-700`; menunggu dan diproses `bg-amber-100 text-amber-800`; dikirim `bg-sky-100 text-sky-800`; dibatalkan, kedaluwarsa, gagal `bg-red-100 text-berry-600`; dikomplain `bg-accent-100 text-accent-700`.
4. Bintang ulasan terisi memakai `text-star`, bintang kosong `text-line`.
5. Admin: sidebar `bg-primary-900 text-white`, menu aktif `bg-primary-700`; area konten tetap `bg-cream`. Grafik Chart.js memakai `#25832F` untuk batang utama dan `#FF6D12` untuk pembanding.
6. Kontras: teks isi harus memenuhi rasio WCAG AA (minimal 4,5:1). Jangan menaruh teks putih di atas `accent-500` untuk teks kecil; gunakan `accent-700` di atas latar terang atau teks tebal besar.
7. Jangan menambah warna di luar tabel ini tanpa persetujuan pemilik proyek. Gunakan warna Tailwind bawaan (amber, sky, red) hanya untuk badge status seperti pada aturan 3.

### 14.2 Kompatibilitas semua perangkat (wajib)

Situs harus nyaman dipakai di ponsel, tablet, laptop, dan layar lebar, baik pelanggan maupun admin. Pendekatan: mobile-first, satu kode untuk semua ukuran layar (tanpa halaman terpisah untuk ponsel).

**Perangkat dan peramban yang didukung**
- Ponsel: Chrome Android dan Safari iOS, dua versi terbaru. Samsung Internet dan Firefox versi terbaru.
- Tablet: iPad dan tablet Android, potret dan lanskap.
- Desktop: Chrome, Edge, Firefox, dan Safari, dua versi terbaru.
- Lebar layar minimum yang didukung: 320 px. Tidak boleh ada scroll horizontal pada halaman mana pun di lebar 320 px sampai 1920 px.

**Dasar teknis**
1. Semua layout memuat `<meta name="viewport" content="width=device-width, initial-scale=1">` (sudah ada di Breeze; jangan dihapus, dan jangan menonaktifkan zoom).
2. Tulis kelas Tailwind untuk ponsel dahulu, lalu tambahkan penyesuaian dengan breakpoint `sm` (640), `md` (768), `lg` (1024), `xl` (1280). Jangan memakai lebar piksel tetap pada kontainer; pakai `max-w-*`, `w-full`, grid, dan flex.
3. Gambar: `w-full object-cover` dengan rasio tetap (`aspect-square` untuk kartu buah, `aspect-[4/3]` untuk detail) agar tata letak tidak melompat; `loading="lazy"` kecuali gambar paling atas halaman.
4. Semua target sentuh (tombol, tautan menu, ikon) minimal 44×44 px dengan jarak antar-target cukup.
5. Kolom isian berukuran font minimal 16 px (`text-base`) agar Safari iOS tidak memperbesar halaman otomatis. Gunakan tipe yang tepat: `type="email"`, `type="tel"` dengan `inputmode="numeric"` untuk no HP dan kode pos, `type="number"` untuk jumlah, dan `autocomplete` yang sesuai pada formulir alamat dan login.
6. Tidak ada fitur yang hanya berfungsi dengan hover. Semua interaksi harus bisa lewat sentuh dan papan ketik.
7. Fokus papan ketik terlihat jelas (`focus-visible:ring-2 ring-primary-600`); setiap gambar punya `alt`; setiap kolom punya `<label>`.
8. Tinggi layar penuh memakai `min-h-dvh` (bukan `100vh`) agar tidak terpotong bilah alamat peramban ponsel.

**Perilaku per halaman**

| Halaman | Ponsel (< 768 px) | Tablet (768 sampai 1023 px) | Desktop (≥ 1024 px) |
| --- | --- | --- | --- |
| Header publik | Logo, ikon cari, ikon keranjang, tombol menu (hamburger, Alpine.js); menu dan pencarian di panel yang terbuka | Menu horizontal ringkas, pencarian terlihat | Menu penuh, pencarian lebar di tengah |
| Katalog | Grid 2 kolom; filter dan urutan dalam panel yang dibuka tombol "Filter" | Grid 3 kolom; filter di atas | Grid 4 kolom; filter di sisi kiri |
| Detail buah | Satu kolom: foto, nama, harga, jumlah, ulasan; bilah tetap di bawah layar berisi harga dan tombol "Tambah ke keranjang" | Dua kolom | Dua kolom dengan ulasan di bawah |
| Keranjang | Daftar kartu per item; ringkasan total di bawah, tombol "Checkout" melekat di dasar layar | Dua kolom | Tabel dan ringkasan di samping |
| Checkout | Satu kolom bertahap (alamat, kurir, bayar, ringkasan); tombol "Buat pesanan" melekat di dasar | Dua kolom | Dua kolom dengan ringkasan melekat (`sticky`) |
| Daftar pesanan | Kartu per pesanan dengan badge status | Kartu atau tabel | Tabel |
| Admin (semua daftar) | Tabel diganti daftar kartu, atau tabel dibungkus `overflow-x-auto` dengan kolom penting di kiri; sidebar menjadi menu geser (hamburger) | Sidebar bisa dilipat | Sidebar tetap di kiri |
| Dashboard admin | Kartu angka 2 kolom, grafik lebar penuh dan bisa digeser horizontal bila perlu | Kartu 3 sampai 4 kolom | Kartu satu baris, grafik dan tabel berdampingan |
| Formulir (profil, alamat, buah, komplain) | Satu kolom, tombol simpan lebar penuh | Satu atau dua kolom | Maksimal `max-w-2xl`, dua kolom bila cocok |

**Pembayaran di ponsel**: popup Midtrans Snap sudah responsif dan harus dibuka dari tombol yang ditekan pengguna (bukan otomatis saat halaman dimuat) agar tidak diblokir peramban ponsel. Setelah pembayaran, halaman detail pesanan dimuat ulang (bagian 11.3).

**Performa pada jaringan seluler**: jalankan `npm run build` untuk produksi (jangan memakai `npm run dev` di server); hindari pustaka JavaScript tambahan; Chart.js dimuat hanya di halaman dashboard admin (`import()` dinamis atau `@push('scripts')`); setiap halaman daftar memakai pagination.

**Cara memeriksa (wajib sebelum milestone dianggap selesai)**
- Buka setiap halaman baru di mode perangkat DevTools pada lebar 320, 360, 390, 768, 1024, 1280, dan 1536 px; pastikan tidak ada scroll horizontal, teks terpotong, atau tombol yang tertutup.
- Uji sekali di ponsel sungguhan (Android atau iPhone) lewat jaringan Wi-Fi yang sama (`php artisan serve --host=0.0.0.0` lalu buka `http://IP-komputer:8000`), khususnya alur belanja dan bayar (M5 dan M6) serta halaman admin (M7 sampai M10).
- Lampirkan daftar halaman yang sudah diperiksa pada bagian "Catatan agent".

## 15. Rencana implementasi per milestone

### M0. Persiapan proyek
- Ganti database ke MySQL: buat database `toko_buah` di Laragon, atur `.env`.
- Pasang Breeze (stack Blade), jalankan `npm install` dan `npm run build`.
- Terapkan font dan palet warna bagian 14.1 (`tailwind.config.js` dan tautan font di layout).
- Buat `config/toko.php`, helper `rupiah()`, middleware `admin` dan `customer`, atur zona waktu.
- Selesai bila: halaman beranda, login, dan register terbuka tanpa galat; `php artisan test` hijau.

### M1. Database dan model
- Semua migration (bagian 7), enum, model dengan relasi dan cast, factory, dan seeder (bagian 16).
- Selesai bila: `php artisan migrate:fresh --seed` berhasil; admin dan data contoh ada.

### M2. Katalog publik (F01, F02)
- Layout publik, daftar buah (pencarian, filter, urutan, pagination), detail buah dengan ulasan.
- Selesai bila: pengunjung tanpa login bisa menelusuri katalog; buah `tampil = false` tidak muncul; test katalog lulus.

### M3. Akun dan profil (F03, F04, F05)
- Penyesuaian Breeze: kolom `no_hp`, redirect berdasarkan peran, hapus fitur hapus akun, teks Indonesia, CRUD alamat.
- Selesai bila: daftar, login, logout, lupa password (lewat log mail), ubah profil, ganti sandi, dan CRUD alamat berjalan; test akses antar pengguna lulus.

### M4. Keranjang (F06)
- Selesai bila: tambah, ubah, hapus keranjang berjalan; batas stok ditegakkan; pengunjung yang menekan "Tambah ke keranjang" diarahkan login lalu kembali.

### M5. Checkout dan pesanan COD (F07, F09, F10)
- `CheckoutService`, `StokService`, halaman checkout, daftar dan detail pesanan, batalkan, konfirmasi diterima.
- Selesai bila: checkout COD menghasilkan pesanan `diproses`, stok berkurang, keranjang kosong; stok tidak pernah negatif pada uji dua checkout bersamaan; test lulus.

### M6. Pembayaran online (F08)
- `PaymentGateway`, `MidtransGateway`, tombol bayar dan Snap, webhook, `toko:simulasi-bayar`, perintah `pesanan:kedaluwarsa`.
- Selesai bila: pesanan online berstatus `menunggu_pembayaran`; setelah simulasi atau webhook sandbox menjadi `diproses`; pesanan lewat batas bayar menjadi `dibatalkan` dan stok kembali; webhook dengan signature salah ditolak; test lulus.

### M7. Admin: buah dan kategori (F14, F15)
- Selesai bila: CRUD kategori dan buah, unggah foto, ubah stok cepat, tampil atau sembunyi berjalan; perubahan langsung terlihat di katalog; pelanggan yang membuka `/admin` mendapat 403.

### M8. Admin: pesanan dan pengiriman (F16)
- Selesai bila: admin dapat memproses, mengirim, membatalkan, mengisi data kurir, dan menandai COD lunas; transisi tidak sah ditolak; test transisi lulus.

### M9. Ulasan dan komplain (F11, F12, F17, F18)
- Selesai bila: ulasan hanya bisa ditulis setelah `selesai` dan sekali per item; rata-rata bintang di katalog akurat; komplain berjalan dua arah; menutup komplain mengembalikan pesanan ke `selesai`; admin bisa menyembunyikan ulasan.

### M10. Dashboard (F13)
- `LaporanService` dan halaman dashboard dengan kartu, grafik Chart.js, buah terlaris, stok menipis, dan filter periode.
- Selesai bila: angka dashboard cocok dengan data uji pada test `LaporanService`.

### M11. Penyelesaian
- Perintah `pesanan:selesai-otomatis`, pemeriksaan akhir responsif seluruh halaman sesuai bagian 14.2, halaman galat 403 dan 404 berbahasa Indonesia, README berisi cara pasang dan menjalankan.
- Selesai bila: seluruh test lulus, Pint bersih, dan alur lengkap (daftar, belanja, bayar, terima, ulas, komplain, lihat di dashboard) berjalan manual di ponsel, tablet, dan desktop tanpa scroll horizontal.

## 16. Data awal (seeder)

- Admin: nama "Admin Toko", email dari `ADMIN_EMAIL`, sandi dari `ADMIN_PASSWORD` (nilai contoh di `.env.example`: `admin@tokobuah.test` dan `ganti-sandi-ini`). Seeder berhenti dengan pesan jelas jika `APP_ENV=production` dan sandi masih nilai contoh.
- Satu pelanggan contoh untuk pengembangan (hanya saat `APP_ENV=local`).
- Kategori: Buah Lokal, Buah Impor, Buah Tropis.
- Sepuluh buah contoh dengan harga dan stok wajar (misalnya pisang, jeruk, mangga, apel, anggur, semangka, melon, pepaya, nanas, jambu), tanpa foto (memakai gambar pengganti).

## 17. Variabel lingkungan (`.env.example`)

```
APP_NAME="Toko Buah"
APP_ENV=local
APP_TIMEZONE=Asia/Makassar
APP_LOCALE=id
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_buah
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log

ADMIN_EMAIL=admin@tokobuah.test
ADMIN_PASSWORD=ganti-sandi-ini

MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
```

`config/toko.php`:

```php
return [
    'ongkir' => ['maxim' => 10000, 'grab' => 12000],   // placeholder, Rupiah
    'batas_bayar_jam' => 24,
    'selesai_otomatis_hari' => 3,
    'stok_menipis' => 5,
];
```

## 18. Pengujian wajib (Feature test)

Minimal test berikut harus ada dan lulus:

1. Pengunjung melihat katalog; buah `tampil = false` tidak muncul dan detailnya 404.
2. Rata-rata bintang hanya menghitung ulasan `tampil = true`.
3. Pengunjung yang membuka keranjang atau checkout diarahkan ke login.
4. Pelanggan tidak bisa membuka `/admin` (403); admin bisa.
5. Pelanggan tidak bisa melihat pesanan atau alamat milik pelanggan lain (403).
6. Keranjang: jumlah melebihi stok ditolak; menambah buah yang sama menjumlahkan.
7. Checkout COD: pesanan `diproses`, stok berkurang, keranjang kosong, `detail_pesanan` menyalin harga.
8. Checkout dengan stok kurang: tidak ada pesanan terbentuk, stok tetap.
9. Harga dari browser diabaikan: mengubah harga di request tidak memengaruhi total.
10. Checkout online: pesanan `menunggu_pembayaran`, `batas_bayar` terisi.
11. Webhook: signature salah ditolak; `settlement` menjadikan `diproses` dan `lunas`; notifikasi ganda tidak mengubah apa pun; `expire` membatalkan dan mengembalikan stok tepat sekali.
12. `pesanan:kedaluwarsa` membatalkan pesanan lewat batas dan mengembalikan stok.
13. Transisi status tidak sah ditolak (contoh: `menunggu_pembayaran` langsung ke `dikirim`).
14. Ulasan: ditolak sebelum `selesai`, ditolak untuk ulasan kedua pada item yang sama, diterima pada kondisi benar.
15. Komplain: ditolak jika status bukan `dikirim` atau `selesai`, ditolak bila sudah ada komplain terbuka; menutup komplain mengembalikan pesanan ke `selesai`.
16. COD: "Tandai lunas" ditolak sebelum `dikirim`.
17. `LaporanService`: omzet dan buah terlaris hanya menghitung pembayaran `lunas`.
18. Ganti sandi menolak sandi lama yang salah.

Gunakan `RefreshDatabase`, factory, dan palsukan `PaymentGateway` pada test (jangan memanggil Midtrans sungguhan).

## 19. Pertanyaan terbuka untuk pemilik proyek

Agent memakai nilai awal di bawah ini sampai pemilik proyek memutuskan lain.

| Pertanyaan | Nilai awal yang dipakai |
| --- | --- |
| Tarif ongkir Maxim dan Grab | Tetap: 10000 dan 12000 (ganti di `config/toko.php`) |
| Apakah DANA tersedia di Midtrans sandbox | Diasumsikan ya; jika tidak, pindah ke Xendit (bagian 4.1) |
| Wilayah layanan antar (batas kota) | Tidak dibatasi |
| Batas waktu bayar | 24 jam |
| Selesai otomatis | 3 hari setelah dikirim |
| Stok untuk buah timbang (misalnya 0,5 kg) | Stok dan jumlah berupa bilangan bulat dalam satuan yang dipilih |

## 20. Catatan agent

(Agent menulis asumsi, penyimpangan, dan paket tambahan di sini, lengkap dengan alasannya.)

### 2026-12-16 (Claude)

**Paket tambahan:** hanya `midtrans/midtrans-php` dan `chart.js`, sesuai bagian 4.3.

**Keputusan yang tidak diatur PRD:**
- `App\Services\PesananService` ditambahkan untuk aksi pesanan (batal, kirim, selesai, komplain, lunas). Daftar transisi sah ada di `Pesanan::ubahStatus()`.
- Route tambahan: `PATCH /alamat/{alamat}/utama` dan `DELETE /keranjang` (kosongkan).
- Route verifikasi email dan konfirmasi sandi bawaan Breeze dihapus (di luar cakupan).
- Alamat pertama otomatis menjadi alamat utama.
- Pembayaran yang sudah `lunas` tetap `lunas` saat pesanan dibatalkan admin (refund manual dicatat di `catatan`). Akibatnya, sesuai definisi 8.3, masih terhitung sebagai penjualan sampai pemilik proyek memutuskan lain.
- Omzet dan buah terlaris dihitung menurut tanggal bayar; omzet termasuk ongkir.
- Kategori yang hanya dipakai buah yang sudah dihapus (soft delete) juga tidak bisa dihapus.
- Gambar pengganti buah tanpa foto memakai emoji di atas gradasi palet.
- Animasi memakai CSS dan JavaScript biasa, dan dimatikan bila perangkat meminta gerak minimal.
- Test memakai database `toko_buah_test` (diatur di `phpunit.xml`).

**Pemeriksaan responsif (tanpa scroll horizontal, lebar 320, 360, 390, 768, 1024, 1280, 1536 px):** `/`, `/buah/{slug}`, `/keranjang`, `/alamat`, `/alamat/create`, `/pesanan`, `/pesanan/{kode}`, `/profile`, `/admin`, `/admin/buah`, `/admin/buah/create`, `/admin/kategori`, `/admin/pesanan`, `/admin/pesanan/{kode}`, `/admin/komplain`, `/admin/ulasan`, `/checkout`, `/login`, `/register`, `/forgot-password`.

**Belum diverifikasi:** pembayaran sandbox Midtrans sungguhan (kunci belum diisi, termasuk ketersediaan DANA), uji di ponsel fisik dan peramban selain Chromium.

### 2026-12-16 (tambahan permintaan pemilik proyek)

Permintaan ini mengubah bagian 7 (skema), 8, 11, dan 16.

- **Daftar metode bayar** di checkout: QRIS, transfer bank, e-wallet (diisi admin di `/admin/pengaturan`), Midtrans (hanya bila kuncinya diisi), dan COD.
- **QRIS mode simulasi:** QR unik per pesanan, diberi label DEMO, tidak bisa dibayar. Untuk QRIS sungguhan diperlukan QRIS resmi toko atau payment gateway.
- **Konfirmasi manual:** pelanggan menekan "Saya sudah bayar", admin menekan "Konfirmasi pembayaran" atau "Tolak". Pesanan yang sudah dilaporkan tidak dibatalkan otomatis dan tidak bisa dibatalkan pelanggan.
- **Batas bayar 30 menit** (`toko.batas_bayar_menit`, menggantikan 24 jam). `pesanan:kedaluwarsa` berjalan tiap menit; halaman pesanan juga membatalkan bila waktunya sudah lewat.
- **Beli sekarang** tanpa mengubah keranjang; **notifikasi** pesanan dikirim (diperiksa tiap 20 detik); **footer** dengan medsos dan lokasi.
- **Skema baru:** tabel `metode_pembayaran` dan `pengaturan`; `pembayaran` + `tujuan_nama`, `tujuan_nomor`, `tujuan_atas_nama`, `kode_qr`, `dilaporkan_pada`; `pesanan` + `notif_kirim`.
- **Paket tambahan:** `qrcode` (npm), untuk menggambar QR di browser.

### 2026-12-16 (tambahan kedua)

- Lencana metode bayar dan ikon medsos memakai warna khas masing-masing, di luar palet bagian 14.1 (atas permintaan pemilik proyek). Lencana berupa tulisan, bukan logo resmi.
- 15 buah contoh tambahan (`BuahContohSeeder`); buah tanpa emoji memakai ilustrasi SVG sendiri.
- **Terpopuler:** jumlah terjual dihitung dari pesanan `selesai` atau `lunas`, tidak termasuk `dibatalkan`. Tampil di beranda (4 teratas) dan sebagai pilihan urutan katalog.
- Stok tetap berkurang saat checkout (8.1). Formulir ubah buah hanya menulis stok bila admin mengubahnya.
