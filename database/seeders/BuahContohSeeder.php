<?php

namespace Database\Seeders;

use App\Models\Buah;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

/** Buah tambahan. Buah yang sudah ada (termasuk yang dihapus) tidak diubah. */
class BuahContohSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Stroberi', 'Buah Impor', 30000, 'pack', 18, 'Stroberi merah segar, manis dengan sedikit asam.'],
            ['Pir', 'Buah Impor', 38000, 'kg', 15, 'Pir renyah dan berair.'],
            ['Kiwi', 'Buah Impor', 40000, 'pack', 14, 'Kiwi kaya vitamin C.'],
            ['Lemon', 'Buah Impor', 32000, 'kg', 20, 'Lemon segar untuk minuman dan masakan.'],
            ['Ceri', 'Buah Impor', 65000, 'pack', 10, 'Ceri merah manis pilihan.'],
            ['Persik', 'Buah Impor', 48000, 'kg', 12, 'Persik harum berdaging lembut.'],
            ['Blueberry', 'Buah Impor', 55000, 'pack', 10, 'Blueberry mungil yang kaya antioksidan.'],
            ['Alpukat', 'Buah Lokal', 26000, 'kg', 22, 'Alpukat mentega, tebal dan legit.'],
            ['Kelapa Muda', 'Buah Tropis', 14000, 'buah', 25, 'Kelapa muda segar dengan air yang manis.'],
            ['Durian', 'Buah Tropis', 75000, 'buah', 8, 'Durian matang dengan daging tebal.'],
            ['Rambutan', 'Buah Lokal', 16000, 'kg', 24, 'Rambutan manis, mudah dikupas.'],
            ['Salak', 'Buah Lokal', 18000, 'kg', 20, 'Salak manis dan renyah.'],
            ['Manggis', 'Buah Tropis', 34000, 'kg', 14, 'Manggis segar berdaging putih.'],
            ['Buah Naga', 'Buah Tropis', 27000, 'kg', 16, 'Buah naga merah yang menyegarkan.'],
            ['Belimbing', 'Buah Lokal', 17000, 'kg', 15, 'Belimbing segar, cocok untuk rujak.'],
        ] as [$nama, $jenis, $harga, $satuan, $stok, $deskripsi]) {
            Buah::withTrashed()->firstOrCreate(['slug' => str($nama)->slug()->value()], [
                'kategori_id' => Kategori::firstOrCreate(['nama' => $jenis])->id,
                'nama' => $nama, 'harga' => $harga, 'satuan' => $satuan, 'stok' => $stok, 'deskripsi' => $deskripsi, 'tampil' => true,
            ]);
        }
    }
}
