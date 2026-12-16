<?php

namespace Database\Seeders;

use App\Models\Buah;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sandi = config('toko.admin.password');
        if (app()->environment('production') && $sandi === 'ganti-sandi-ini') {
            throw new RuntimeException('Ganti ADMIN_PASSWORD di .env sebelum menjalankan seeder di produksi.');
        }

        $admin = User::query()->updateOrCreate(['email' => config('toko.admin.email')], ['name' => 'Admin Toko', 'password' => Hash::make($sandi)]);
        $admin->forceFill(['role' => 'admin'])->save();

        if (app()->environment('local')) {
            User::query()->firstOrCreate(['email' => 'pelanggan@tokobuah.test'], ['name' => 'Pelanggan Contoh', 'password' => Hash::make('password'), 'no_hp' => '081200000000']);
        }

        $this->call(MetodePembayaranSeeder::class);

        $kategori = collect(['Buah Lokal', 'Buah Impor', 'Buah Tropis'])->mapWithKeys(fn ($nama) => [$nama => Kategori::firstOrCreate(['nama' => $nama])]);

        foreach ([
            ['Pisang', 'Buah Lokal', 18000, 'kg', 30, 'Pisang matang pohon, manis legit, pas untuk camilan dan olahan.'],
            ['Jeruk', 'Buah Lokal', 22000, 'kg', 25, 'Jeruk segar berair, kaya vitamin C untuk menemani hari.'],
            ['Mangga', 'Buah Tropis', 28000, 'kg', 20, 'Mangga harum berdaging tebal dengan rasa manis segar.'],
            ['Apel', 'Buah Impor', 35000, 'kg', 15, 'Apel renyah dan manis, tahan lama di kulkas.'],
            ['Anggur', 'Buah Impor', 45000, 'pack', 12, 'Anggur pilihan tanpa banyak biji, siap santap.'],
            ['Semangka', 'Buah Tropis', 15000, 'buah', 18, 'Semangka merah segar, juara pelepas dahaga.'],
            ['Melon', 'Buah Tropis', 20000, 'buah', 16, 'Melon harum dengan daging lembut dan manis.'],
            ['Pepaya', 'Buah Lokal', 17000, 'buah', 20, 'Pepaya manis yang baik untuk pencernaan.'],
            ['Nanas', 'Buah Tropis', 19000, 'buah', 14, 'Nanas madu, manis dengan sentuhan asam segar.'],
            ['Jambu', 'Buah Lokal', 21000, 'kg', 5, 'Jambu kristal renyah dengan biji sedikit.'],
        ] as [$nama, $jenis, $harga, $satuan, $stok, $deskripsi]) {
            Buah::withTrashed()->firstOrCreate(['slug' => str($nama)->slug()], ['kategori_id' => $kategori[$jenis]->id, 'nama' => $nama, 'harga' => $harga, 'satuan' => $satuan, 'stok' => $stok, 'deskripsi' => $deskripsi, 'tampil' => true]);
        }

        $this->call(BuahContohSeeder::class);
    }
}
