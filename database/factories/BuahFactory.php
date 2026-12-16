<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BuahFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => \App\Models\Kategori::factory(),
            'nama' => $nama = 'Buah '.fake()->unique()->numberBetween(1, 999999),
            'slug' => str($nama)->slug()->value(),
            'harga' => fake()->numberBetween(10, 50) * 1000,
            'satuan' => 'kg',
            'stok' => 10,
            'tampil' => true,
        ];
    }
}
