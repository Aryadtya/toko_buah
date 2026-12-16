<?php

namespace Database\Factories;

use App\Enums\StatusPesanan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PesananFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => 'TB-'.now()->format('Ymd').'-'.strtoupper(fake()->unique()->bothify('??????')),
            'user_id' => User::factory(),
            'alamat_teks' => fake()->address(),
            'status' => StatusPesanan::DIPROSES,
            'subtotal' => 20000,
            'total' => 30000,
        ];
    }
}
