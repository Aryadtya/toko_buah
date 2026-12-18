<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AlamatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\KomplainController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UlasanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('beranda');
Route::get('/buah', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/buah/{buah:slug}', [KatalogController::class, 'show'])->name('katalog.show');

Route::get('/foto/{path}', FotoController::class)->where('path', '.+')->name('foto.tampil');

Route::post('/midtrans/notification', MidtransWebhookController::class)->middleware('throttle:30,1')->name('midtrans.notifikasi');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'customer'])->group(function () {
    Route::patch('/alamat/{alamat}/utama', [AlamatController::class, 'utama'])->name('alamat.utama');
    Route::resource('alamat', AlamatController::class)->except('show')->parameters(['alamat' => 'alamat']);

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::delete('/keranjang', [KeranjangController::class, 'kosongkan'])->name('keranjang.kosongkan');
    Route::patch('/keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/notifikasi', [PesananController::class, 'notifikasi'])->name('pesanan.notifikasi');
    Route::get('/pesanan/{pesanan:kode}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan:kode}/lapor', [PesananController::class, 'lapor'])->name('pesanan.lapor');
    Route::post('/pesanan/{pesanan:kode}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::post('/pesanan/{pesanan:kode}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
    Route::post('/pesanan/{pesanan:kode}/selesai', [PesananController::class, 'selesai'])->name('pesanan.selesai');

    Route::post('/detail-pesanan/{detail}/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::get('/pesanan/{pesanan:kode}/komplain', [KomplainController::class, 'create'])->name('komplain.create');
    Route::post('/pesanan/{pesanan:kode}/komplain', [KomplainController::class, 'store'])->name('komplain.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::patch('/buah/{buah}/stok', [Admin\BuahController::class, 'stok'])->name('buah.stok');
    Route::patch('/buah/{buah}/tampil', [Admin\BuahController::class, 'tampil'])->name('buah.tampil');
    Route::resource('buah', Admin\BuahController::class)->parameters(['buah' => 'buah']);
    Route::resource('kategori', Admin\KategoriController::class)->parameters(['kategori' => 'kategori']);

    Route::get('/pelanggan', [Admin\PelangganController::class, 'index'])->name('pelanggan.index');
    Route::delete('/pelanggan/{pelanggan}', [Admin\PelangganController::class, 'destroy'])->name('pelanggan.destroy');
    Route::get('/pengaturan', [Admin\PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/info', [Admin\PengaturanController::class, 'simpanInfo'])->name('pengaturan.info');
    Route::post('/pengaturan/rekening', [Admin\PengaturanController::class, 'tambahRekening'])->name('pengaturan.rekening.tambah');
    Route::put('/pengaturan/rekening/{metode}', [Admin\PengaturanController::class, 'ubahRekening'])->name('pengaturan.rekening.ubah');
    Route::delete('/pengaturan/rekening/{metode}', [Admin\PengaturanController::class, 'hapusRekening'])->name('pengaturan.rekening.hapus');

    Route::get('/pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan:kode}', [Admin\PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan:kode}', [Admin\PesananController::class, 'update'])->name('pesanan.update');

    Route::get('/komplain', [Admin\KomplainController::class, 'index'])->name('komplain.index');
    Route::get('/komplain/{komplain}', [Admin\KomplainController::class, 'show'])->name('komplain.show');
    Route::patch('/komplain/{komplain}', [Admin\KomplainController::class, 'update'])->name('komplain.update');

    Route::get('/ulasan', [Admin\UlasanController::class, 'index'])->name('ulasan.index');
    Route::patch('/ulasan/{ulasan}', [Admin\UlasanController::class, 'update'])->name('ulasan.update');
});

require __DIR__.'/auth.php';
