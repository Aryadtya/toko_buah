<?php

namespace Tests\Feature;

use App\Models\Alamat;
use App\Models\Buah;
use App\Models\MetodePembayaran;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\PesananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiturTambahanTest extends TestCase
{
    use RefreshDatabase;

    private function rekening(string $jenis = 'qris'): MetodePembayaran
    {
        return MetodePembayaran::create(['jenis' => $jenis, 'nama' => strtoupper($jenis), 'nomor' => '0000111', 'atas_nama' => 'Toko Uji']);
    }

    private function beli(MetodePembayaran $rekening, ?User $user = null): Pesanan
    {
        $user ??= User::factory()->create();
        $buah = Buah::factory()->create(['stok' => 10]);
        $alamat = Alamat::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post('/checkout', [
            'alamat_id' => $alamat->id, 'layanan' => 'maxim', 'bayar' => "rek-{$rekening->id}",
            'beli_buah_id' => $buah->id, 'beli_jumlah' => 3,
        ])->assertSessionHasNoErrors();

        return Pesanan::latest('id')->firstOrFail();
    }

    public function test_beli_sekarang_tidak_mengubah_keranjang(): void
    {
        $user = User::factory()->create();
        $lain = Buah::factory()->create();
        $user->keranjang()->create(['buah_id' => $lain->id, 'jumlah' => 1]);
        Alamat::factory()->create(['user_id' => $user->id]);
        $buah = Buah::factory()->create(['stok' => 5, 'nama' => 'Sirsak', 'slug' => 'sirsak']);

        $this->actingAs($user)->get("/checkout?beli={$buah->id}&jumlah=99")->assertOk()->assertSee('Sirsak × 5');
        $pesanan = $this->beli($this->rekening(), $user);

        $this->assertSame(1, $pesanan->detailPesanan()->count());
        $this->assertSame(1, $user->keranjang()->count());
    }

    public function test_beli_sekarang_tanpa_alamat_kembali_ke_checkout(): void
    {
        $user = User::factory()->create();
        $buah = Buah::factory()->create();
        $url = "/checkout?beli={$buah->id}&jumlah=2";

        $this->actingAs($user)->get($url)->assertRedirect('/alamat/create');
        $this->post('/alamat', ['penerima' => 'A', 'no_hp' => '0812', 'alamat_lengkap' => 'Jl. A', 'kota' => 'Gorontalo'])
            ->assertRedirectContains("beli={$buah->id}");
    }

    public function test_qris_unik_per_pesanan_dan_batas_30_menit(): void
    {
        $rekening = $this->rekening();
        $a = $this->beli($rekening);
        $b = $this->beli($rekening);

        $this->assertSame('qris', $a->pembayaran->channel);
        $this->assertNotSame($a->pembayaran->kode_qr, $b->pembayaran->kode_qr);
        $this->assertTrue($a->batas_bayar->between(now()->addMinutes(29), now()->addMinutes(31)));
        $this->actingAs($a->user)->get('/pesanan/'.$a->kode)->assertOk()->assertSee('data-qr=', false)->assertSee($a->pembayaran->kode_qr)->assertSee('tidak bisa dibayar');
    }

    public function test_rekening_nonaktif_ditolak(): void
    {
        $user = User::factory()->create();
        $rekening = $this->rekening('transfer');
        $rekening->update(['aktif' => false]);
        $alamat = Alamat::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post('/checkout', ['alamat_id' => $alamat->id, 'layanan' => 'maxim', 'bayar' => "rek-{$rekening->id}"])
            ->assertSessionHasErrors('rekening_id');
        $this->assertSame(0, Pesanan::count());
    }

    public function test_lapor_bayar_lalu_admin_konfirmasi(): void
    {
        $pesanan = $this->beli($this->rekening('transfer'));
        $this->actingAs($pesanan->user)->post("/pesanan/{$pesanan->kode}/lapor")->assertSessionHas('success');
        $this->post("/pesanan/{$pesanan->kode}/batal")->assertSessionHas('error');

        // Sudah dilaporkan: tidak dibatalkan otomatis.
        $this->travel(31)->minutes();
        $this->artisan('pesanan:kedaluwarsa');
        $this->get('/pesanan/'.$pesanan->kode)->assertOk();
        $this->assertSame('menunggu_pembayaran', $pesanan->fresh()->status->value);

        $this->actingAs($this->admin())->get('/admin/pesanan/'.$pesanan->kode)->assertOk()->assertSee('Konfirmasi pembayaran');
        $this->patch("/admin/pesanan/{$pesanan->kode}", ['aksi' => 'konfirmasi'])->assertSessionHas('success');
        $this->assertSame('diproses', $pesanan->fresh()->status->value);
        $this->assertSame('lunas', $pesanan->pembayaran->fresh()->status->value);
    }

    public function test_admin_menolak_pembayaran_mengembalikan_stok(): void
    {
        $pesanan = $this->beli($this->rekening('ewallet'));

        $this->actingAs($this->admin())->patch("/admin/pesanan/{$pesanan->kode}", ['aksi' => 'tolak'])->assertSessionHas('success');
        $this->assertSame('dibatalkan', $pesanan->fresh()->status->value);
        $this->assertSame(10, $pesanan->detailPesanan->first()->buah->fresh()->stok);
    }

    public function test_lewat_30_menit_dibatalkan_saat_halaman_dibuka(): void
    {
        $pesanan = $this->beli($this->rekening());
        $this->travel(31)->minutes();

        $this->actingAs($pesanan->user)->get('/pesanan/'.$pesanan->kode)->assertOk();
        $this->assertSame('dibatalkan', $pesanan->fresh()->status->value);
        $this->post("/pesanan/{$pesanan->kode}/lapor")->assertSessionHas('error');
    }

    public function test_notifikasi_muncul_saat_dikirim_dan_hilang_saat_dibuka(): void
    {
        $pesanan = $this->pesanan();
        $this->actingAs($pesanan->user)->getJson('/pesanan/notifikasi')->assertJson(['jumlah' => 0]);

        app(PesananService::class)->kirim($pesanan);
        $this->getJson('/pesanan/notifikasi')->assertJson(['jumlah' => 1]);
        $this->get('/pesanan')->assertSee('Baru dikirim');
        $this->get('/pesanan/'.$pesanan->kode)->assertOk();
        $this->getJson('/pesanan/notifikasi')->assertJson(['jumlah' => 0]);
    }

    public function test_admin_mengelola_rekening_dan_info_footer(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/pengaturan/rekening', ['jenis' => 'transfer', 'nama' => 'BNI', 'nomor' => '000222', 'atas_nama' => 'Toko', 'aktif' => '1'])->assertSessionHas('success');
        $rekening = MetodePembayaran::firstOrFail();
        $this->put("/admin/pengaturan/rekening/{$rekening->id}", ['jenis' => 'transfer', 'nama' => 'BNI', 'nomor' => '000333', 'atas_nama' => 'Toko'])->assertSessionHas('success');
        $this->assertFalse($rekening->fresh()->aktif);
        $this->get('/admin/pengaturan')->assertOk()->assertSee('000333');

        $this->put('/admin/pengaturan/info', ['alamat' => 'Jl. Uji 9', 'instagram' => 'toko.uji', 'whatsapp' => '628000'])->assertSessionHas('success');
        $this->get('/')->assertSee('Jl. Uji 9')->assertSee('instagram.com/toko.uji', false)->assertSee('wa.me/628000', false);
        $this->put('/admin/pengaturan/info', ['alamat' => 'x', 'instagram' => 'a"><script>'])->assertSessionHasErrors('instagram');
        $this->delete("/admin/pengaturan/rekening/{$rekening->id}");
        $this->assertDatabaseCount('metode_pembayaran', 0);
    }

    public function test_pelanggan_tidak_bisa_membuka_pengaturan(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/pengaturan')->assertForbidden();
    }

    public function test_stok_berkurang_otomatis_dan_tidak_tertimpa_form_admin(): void
    {
        $buah = Buah::factory()->create(['stok' => 10]);
        $data = ['nama' => $buah->nama, 'kategori_id' => $buah->kategori_id, 'harga' => $buah->harga, 'satuan' => 'kg', 'tampil' => '1'];
        $this->pesanan(buah: $buah, jumlah: 4);
        $this->assertSame(6, $buah->fresh()->stok);

        // Admin membuka form saat stok 10, lalu menyimpan tanpa mengubah stok.
        $this->actingAs($this->admin())->put("/admin/buah/{$buah->id}", $data + ['stok' => 10, 'stok_awal' => 10]);
        $this->assertSame(6, $buah->fresh()->stok);
        $this->put("/admin/buah/{$buah->id}", $data + ['stok' => 25, 'stok_awal' => 6]);
        $this->assertSame(25, $buah->fresh()->stok);
    }

    public function test_terpopuler_menghitung_pembelian_yang_berhasil(): void
    {
        $laris = Buah::factory()->create(['nama' => 'Laris', 'slug' => 'laris', 'stok' => 50]);
        $batal = Buah::factory()->create(['nama' => 'Batalan', 'slug' => 'batalan', 'stok' => 50]);
        $service = app(PesananService::class);
        $pesanan = $this->pesanan(buah: $laris, jumlah: 3);
        $service->kirim($pesanan);
        $service->selesaikan($pesanan);
        $service->batalkan($this->pesanan(buah: $batal, jumlah: 20));

        $hasil = Buah::denganTerjual()->pluck('terjual', 'id');
        $this->assertSame(3, (int) $hasil[$laris->id]);
        $this->assertSame(0, (int) $hasil[$batal->id]);
        $this->get('/')->assertSee('Terpopuler')->assertSee('3 terjual');
        $this->get('/buah?urut=terpopuler')->assertOk()->assertSeeInOrder(['Laris', 'Batalan']);
    }

    public function test_admin_menghapus_pelanggan_tanpa_pesanan_saja(): void
    {
        $kosong = User::factory()->create(['email' => 'lupa@example.com']);
        Alamat::factory()->create(['user_id' => $kosong->id]);
        $pernahBeli = $this->pesanan()->user;
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/pelanggan')->assertOk()->assertSee('lupa@example.com');

        $this->delete("/admin/pelanggan/{$pernahBeli->id}")->assertSessionHas('error');
        $this->assertModelExists($pernahBeli);
        $this->delete("/admin/pelanggan/{$admin->id}")->assertForbidden();
        $this->delete("/admin/pelanggan/{$kosong->id}")->assertSessionHas('success');
        $this->assertModelMissing($kosong);
        $this->assertDatabaseCount('alamat', 1);
    }

    public function test_pelanggan_tidak_bisa_membuka_daftar_pelanggan(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/pelanggan')->assertForbidden();
        $this->delete("/admin/pelanggan/{$user->id}")->assertForbidden();
    }
}
