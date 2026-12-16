<?php

use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\AlamatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('beranda');
Route::get('/buah', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/buah/{buah:slug}', [KatalogController::class, 'show'])->name('katalog.show');

Route::get('/dashboard', fn () => redirect()->route('beranda'))->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'customer'])->group(function () {
    Route::resource('alamat', AlamatController::class)->except('show');
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan:kode}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan:kode}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
    Route::post('/pesanan/{pesanan:kode}/selesai', [PesananController::class, 'selesai'])->name('pesanan.selesai');
});

require __DIR__.'/auth.php';
