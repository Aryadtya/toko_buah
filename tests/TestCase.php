<?php

namespace Tests;

use App\Models\Alamat;
use App\Models\Buah;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    protected function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    /** Membuat pesanan lewat CheckoutService agar datanya sama dengan alur asli. */
    protected function pesanan(string $metode = 'cod', ?User $user = null, ?Buah $buah = null, int $jumlah = 2): Pesanan
    {
        $user ??= User::factory()->create();
        $buah ??= Buah::factory()->create(['harga' => 10000, 'stok' => 10]);
        $alamat = Alamat::factory()->create(['user_id' => $user->id]);
        $user->keranjang()->create(['buah_id' => $buah->id, 'jumlah' => $jumlah]);

        return app(CheckoutService::class)->buatPesanan($user, ['alamat_id' => $alamat->id, 'layanan' => 'maxim', 'metode' => $metode]);
    }
}
