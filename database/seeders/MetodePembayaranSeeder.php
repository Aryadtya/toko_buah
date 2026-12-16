<?php

namespace Database\Seeders;

use App\Models\MetodePembayaran;
use Illuminate\Database\Seeder;

/** Rekening contoh (nomor palsu) untuk pengembangan. Ganti lewat menu Pengaturan admin. */
class MetodePembayaranSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        foreach ([['qris', 'QRIS', '0000000000'], ['transfer', 'BCA', '0000000000'], ['transfer', 'BRI', '000000000000000'], ['ewallet', 'DANA', '080000000000']] as [$jenis, $nama, $nomor]) {
            MetodePembayaran::firstOrCreate(['jenis' => $jenis, 'nama' => $nama], ['nomor' => $nomor, 'atas_nama' => 'Toko Buah (contoh)']);
        }
    }
}
