<?php

namespace Tests\Feature;

use App\Models\Alamat;
use App\Models\Buah;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeranjangCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_keranjang_menjumlahkan_dan_menolak_melebihi_stok(): void
    {
        $user = User::factory()->create();
        $buah = Buah::factory()->create(['stok' => 5]);

        $this->actingAs($user)->post('/keranjang', ['buah_id' => $buah->id, 'jumlah' => 2]);
        $this->actingAs($user)->post('/keranjang', ['buah_id' => $buah->id, 'jumlah' => 2]);
        $this->assertSame(1, $user->keranjang()->count());
        $this->assertSame(4, $user->keranjang()->first()->jumlah);

        $this->actingAs($user)->post('/keranjang', ['buah_id' => $buah->id, 'jumlah' => 2])->assertSessionHas('error');
        $item = $user->keranjang()->first();
        $this->actingAs($user)->patch("/keranjang/{$item->id}", ['jumlah' => 6])->assertSessionHasErrors('jumlah');
        $this->assertSame(4, $item->fresh()->jumlah);

        $this->actingAs($user)->get('/keranjang')->assertOk()->assertSee($buah->nama);
        $this->actingAs($user)->delete('/keranjang')->assertSessionHas('success');
        $this->assertSame(0, $user->keranjang()->count());
    }

    public function test_checkout_cod_mengabaikan_harga_dari_browser(): void
    {
        $user = User::factory()->create();
        $buah = Buah::factory()->create(['harga' => 18000, 'stok' => 10]);
        $alamat = Alamat::factory()->create(['user_id' => $user->id]);
        $user->keranjang()->create(['buah_id' => $buah->id, 'jumlah' => 3]);

        $this->actingAs($user)->get('/checkout')->assertOk();
        $this->actingAs($user)->post('/checkout', [
            'alamat_id' => $alamat->id, 'layanan' => 'grab', 'metode' => 'cod',
            'total' => 1, 'harga' => 1, 'ongkir' => 0,
        ])->assertRedirect();

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame('diproses', $pesanan->status->value);
        $this->assertSame(54000, $pesanan->subtotal);
        $this->assertSame(66000, $pesanan->total);
        $this->assertNull($pesanan->batas_bayar);
        $this->assertSame(18000, $pesanan->detailPesanan->first()->harga_satuan);
        $this->assertStringContainsString($alamat->penerima, $pesanan->alamat_teks);
        $this->assertSame(7, $buah->fresh()->stok);
        $this->assertSame(0, $user->keranjang()->count());
        $this->actingAs($user)->get('/pesanan/'.$pesanan->kode)->assertOk()->assertSee($pesanan->kode);
        $this->actingAs($user)->get('/pesanan')->assertOk()->assertSee($pesanan->kode);
    }

    public function test_checkout_dengan_stok_kurang_tidak_membuat_pesanan(): void
    {
        $user = User::factory()->create();
        $cukup = Buah::factory()->create(['stok' => 10]);
        $kurang = Buah::factory()->create(['stok' => 1, 'nama' => 'Kiwi', 'slug' => 'kiwi']);
        $alamat = Alamat::factory()->create(['user_id' => $user->id]);
        $user->keranjang()->create(['buah_id' => $cukup->id, 'jumlah' => 2]);
        $user->keranjang()->create(['buah_id' => $kurang->id, 'jumlah' => 2]);

        $this->actingAs($user)->post('/checkout', ['alamat_id' => $alamat->id, 'layanan' => 'maxim', 'metode' => 'cod'])
            ->assertRedirect('/keranjang')->assertSessionHas('error', fn ($pesan) => str_contains($pesan, 'Kiwi'));

        $this->assertSame(0, Pesanan::count());
        $this->assertSame(10, $cukup->fresh()->stok);
        $this->assertSame(1, $kurang->fresh()->stok);
    }

    public function test_checkout_online_menunggu_pembayaran(): void
    {
        $pesanan = $this->pesanan('online');

        $this->assertSame('menunggu_pembayaran', $pesanan->status->value);
        $this->assertTrue($pesanan->batas_bayar->between(now()->addMinutes(29), now()->addMinutes(31)));
        $this->actingAs($pesanan->user)->get('/pesanan/'.$pesanan->kode)->assertOk()->assertSee('Bayar sekarang');
    }

    public function test_checkout_tanpa_alamat_diarahkan_membuat_alamat(): void
    {
        $user = User::factory()->create();
        $user->keranjang()->create(['buah_id' => Buah::factory()->create()->id, 'jumlah' => 1]);

        $this->actingAs($user)->get('/checkout')->assertRedirect('/alamat/create');
    }

    public function test_pengunjung_kembali_ke_halaman_buah_setelah_login(): void
    {
        $user = User::factory()->create();
        $buah = Buah::factory()->create();

        $this->get('/login?kembali='.$buah->slug);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('katalog.show', $buah->slug));
    }
}
