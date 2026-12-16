<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AlamatFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'penerima' => fake()->name(),
            'no_hp' => '08123456789',
            'alamat_lengkap' => fake()->streetAddress(),
            'kota' => 'Gorontalo',
            'kode_pos' => '96115',
            'is_utama' => true,
        ];
    }
}
