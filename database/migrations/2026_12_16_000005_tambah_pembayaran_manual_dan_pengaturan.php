<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metode_pembayaran', function (Blueprint $t) {
            $t->id();
            $t->string('jenis', 20);
            $t->string('nama', 50);
            $t->string('nomor', 50);
            $t->string('atas_nama', 100);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
        Schema::create('pengaturan', function (Blueprint $t) {
            $t->string('kunci', 50)->primary();
            $t->text('nilai')->nullable();
            $t->timestamps();
        });
        // Tujuan pembayaran disalin ke pesanan agar tidak berubah saat admin mengubah rekening.
        Schema::table('pembayaran', function (Blueprint $t) {
            $t->string('tujuan_nama', 50)->nullable();
            $t->string('tujuan_nomor', 50)->nullable();
            $t->string('tujuan_atas_nama', 100)->nullable();
            $t->string('kode_qr', 32)->nullable();
            $t->timestamp('dilaporkan_pada')->nullable();
        });
        Schema::table('pesanan', fn (Blueprint $t) => $t->boolean('notif_kirim')->default(false));
    }

    public function down(): void
    {
        Schema::table('pesanan', fn (Blueprint $t) => $t->dropColumn('notif_kirim'));
        Schema::table('pembayaran', fn (Blueprint $t) => $t->dropColumn(['tujuan_nama', 'tujuan_nomor', 'tujuan_atas_nama', 'kode_qr', 'dilaporkan_pada']));
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('metode_pembayaran');
    }
};
