<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tempat foto saat disimpan di database (FOTO_DISK=database). Isi berupa base64.
        Schema::create('berkas', function (Blueprint $t) {
            $t->id();
            $t->string('path')->unique();
            $t->string('mime', 100);
            $t->unsignedInteger('ukuran')->default(0);
            $t->longText('isi');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};
