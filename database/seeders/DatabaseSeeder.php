<?php

namespace Database\Seeders;

use App\Models\Buah;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@tokobuah.test')], [
            'name' => 'Admin Toko', 'password' => Hash::make(env('ADMIN_PASSWORD', 'ganti-sandi-ini')),
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        if (app()->environment('local')) {
            $customer = User::query()->firstOrCreate(['email' => 'pelanggan@tokobuah.test'], ['name' => 'Pelanggan Contoh', 'password' => Hash::make('password')]);
            $customer->forceFill(['role' => 'customer'])->save();
        }

        $kategori = collect(['Buah Lokal', 'Buah Impor', 'Buah Tropis'])->mapWithKeys(fn ($nama) => [$nama => Kategori::firstOrCreate(['nama' => $nama])]);
        foreach ([
            ['Pisang', 'Buah Lokal', 18000, 'kg', 30], ['Jeruk', 'Buah Lokal', 22000, 'kg', 25], ['Mangga', 'Buah Tropis', 28000, 'kg', 20],
            ['Apel', 'Buah Impor', 35000, 'kg', 15], ['Anggur', 'Buah Impor', 45000, 'pack', 12], ['Semangka', 'Buah Tropis', 15000, 'buah', 18],
            ['Melon', 'Buah Tropis', 20000, 'buah', 16], ['Pepaya', 'Buah Lokal', 17000, 'buah', 20], ['Nanas', 'Buah Tropis', 19000, 'buah', 14], ['Jambu', 'Buah Lokal', 21000, 'kg', 10],
        ] as [$nama, $jenis, $harga, $satuan, $stok]) {
            Buah::updateOrCreate(['slug' => str($nama)->slug()], ['kategori_id' => $kategori[$jenis]->id, 'nama' => $nama, 'harga' => $harga, 'satuan' => $satuan, 'stok' => $stok, 'tampil' => true]);
        }
    }
}
