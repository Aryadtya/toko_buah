<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('penerima', 100);
            $t->string('no_hp', 20);
            $t->text('alamat_lengkap');
            $t->string('kota', 100);
            $t->string('kode_pos', 10)->nullable();
            $t->boolean('is_utama')->default(false);
            $t->softDeletes();
            $t->timestamps();
        });
        Schema::create('kategori', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 100)->unique();
            $t->timestamps();
        });
        Schema::create('buah', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $t->string('nama', 150);
            $t->string('slug', 160)->unique();
            $t->text('deskripsi')->nullable();
            $t->unsignedInteger('harga');
            $t->string('satuan', 20)->default('kg');
            $t->unsignedInteger('stok')->default(0);
            $t->string('foto')->nullable();
            $t->boolean('tampil')->default(true);
            $t->softDeletes();
            $t->timestamps();
            $t->index(['tampil', 'kategori_id']);
        });
        Schema::create('keranjang', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('buah_id')->constrained('buah')->cascadeOnDelete();
            $t->unsignedSmallInteger('jumlah');
            $t->timestamps();
            $t->unique(['user_id', 'buah_id']);
        });
        Schema::create('pesanan', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 24)->unique();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('alamat_id')->nullable()->constrained('alamat')->nullOnDelete();
            $t->text('alamat_teks');
            $t->string('status', 30);
            $t->unsignedInteger('subtotal');
            $t->unsignedInteger('total');
            $t->text('catatan')->nullable();
            $t->timestamp('batas_bayar')->nullable();
            $t->timestamp('selesai_pada')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'status']);
            $t->index(['status', 'created_at']);
        });
        Schema::create('detail_pesanan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->foreignId('buah_id')->constrained('buah')->restrictOnDelete();
            $t->string('nama_buah', 150);
            $t->string('satuan', 20);
            $t->unsignedSmallInteger('jumlah');
            $t->unsignedInteger('harga_satuan');
            $t->timestamps();
        });
        Schema::create('pengiriman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete()->unique();
            $t->string('layanan', 20);
            $t->unsignedInteger('ongkir');
            $t->string('status_kirim', 30)->default('belum_dipesan');
            $t->string('no_referensi', 100)->nullable();
            $t->text('catatan_kurir')->nullable();
            $t->timestamp('dikirim_pada')->nullable();
            $t->timestamp('diterima_pada')->nullable();
            $t->timestamps();
        });
        Schema::create('pembayaran', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete()->unique();
            $t->string('metode', 10);
            $t->string('channel', 50)->nullable();
            $t->unsignedInteger('jumlah');
            $t->string('status', 20)->default('belum_dibayar');
            $t->string('referensi_gateway', 100)->nullable();
            $t->string('snap_token')->nullable();
            $t->timestamp('dibayar_pada')->nullable();
            $t->timestamps();
        });
        Schema::create('ulasan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('detail_id')->constrained('detail_pesanan')->cascadeOnDelete()->unique();
            $t->unsignedTinyInteger('rating');
            $t->text('komentar')->nullable();
            $t->boolean('tampil')->default(true);
            $t->timestamps();
        });
        Schema::create('komplain', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->string('jenis', 30);
            $t->text('deskripsi');
            $t->string('foto_bukti')->nullable();
            $t->string('status', 20)->default('baru');
            $t->text('tanggapan')->nullable();
            $t->timestamp('ditanggapi_pada')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['komplain', 'ulasan', 'pembayaran', 'pengiriman', 'detail_pesanan', 'pesanan', 'keranjang', 'buah', 'kategori', 'alamat'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
