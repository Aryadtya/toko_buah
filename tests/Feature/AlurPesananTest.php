<?php

namespace Tests\Feature;

use App\Exceptions\AturanBisnis;
use App\Models\Pesanan;
use App\Services\LaporanService;
use App\Services\PesananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurPesananTest extends TestCase
{
    use RefreshDatabase;

    private function aksi(Pesanan $pesanan, string $aksi, array $data = [])
    {
        return $this->actingAs($this->admin())->from('/admin')->patch("/admin/pesanan/{$pesanan->kode}", ['aksi' => $aksi] + $data);
    }

    public function test_transisi_tidak_sah_ditolak(): void
    {
        $pesanan = $this->pesanan('online');

        $this->aksi($pesanan, 'kirim')->assertSessionHas('error');
        $this->assertSame('menunggu_pembayaran', $pesanan->fresh()->status->value);

        $this->expectException(AturanBisnis::class);
        app(PesananService::class)->kirim($pesanan);
    }

    public function test_cod_hanya_bisa_lunas_setelah_dikirim(): void
    {
        $pesanan = $this->pesanan();

        $this->aksi($pesanan, 'lunas')->assertSessionHas('error');
        $this->aksi($pesanan, 'kurir', ['status_kirim' => 'kurir_dipesan', 'no_referensi' => 'MX-1'])->assertSessionHas('success');
        $this->aksi($pesanan, 'kirim')->assertSessionHas('success');
        $this->assertNotNull($pesanan->pengiriman->fresh()->dikirim_pada);
        $this->aksi($pesanan, 'batal')->assertSessionHas('error');
        $this->aksi($pesanan, 'lunas')->assertSessionHas('success');
        $this->assertSame('lunas', $pesanan->pembayaran->fresh()->status->value);
    }

    public function test_admin_membatalkan_mengembalikan_stok_sekali(): void
    {
        $pesanan = $this->pesanan(jumlah: 3);

        $this->aksi($pesanan, 'batal')->assertSessionHas('success');
        $this->aksi($pesanan, 'batal')->assertSessionHas('error');
        $this->assertSame(10, $pesanan->detailPesanan->first()->buah->fresh()->stok);
    }

    public function test_konfirmasi_diterima_dan_selesai_otomatis(): void
    {
        $manual = $this->pesanan();
        $otomatis = $this->pesanan();
        $service = app(PesananService::class);
        $service->kirim($manual);
        $service->kirim($otomatis);

        $this->actingAs($manual->user)->post("/pesanan/{$manual->kode}/selesai")->assertSessionHas('success');
        $this->assertNotNull($manual->fresh()->selesai_pada);

        $this->artisan('pesanan:selesai-otomatis');
        $this->assertSame('dikirim', $otomatis->fresh()->status->value);
        $this->travel(4)->days();
        $this->artisan('pesanan:selesai-otomatis');
        $this->assertSame('selesai', $otomatis->fresh()->status->value);
    }

    public function test_ulasan_hanya_setelah_selesai_dan_sekali(): void
    {
        $pesanan = $this->pesanan();
        $url = '/detail-pesanan/'.$pesanan->detailPesanan->first()->id.'/ulasan';
        $this->actingAs($pesanan->user);

        $this->post($url, ['rating' => 5])->assertSessionHas('error');
        app(PesananService::class)->kirim($pesanan);
        app(PesananService::class)->selesaikan($pesanan);
        $this->post($url, ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post($url, ['rating' => 5, 'komentar' => 'Segar sekali'])->assertSessionHas('success');
        $this->post($url, ['rating' => 1])->assertSessionHas('error');
        $this->assertDatabaseCount('ulasan', 1);
        $this->get('/pesanan/'.$pesanan->kode)->assertOk()->assertSee('Segar sekali');
        $this->get('/buah/'.$pesanan->detailPesanan->first()->buah->slug)->assertSee('Segar sekali');
    }

    public function test_komplain_dan_penutupannya(): void
    {
        $pesanan = $this->pesanan();
        $url = "/pesanan/{$pesanan->kode}/komplain";
        $data = ['jenis' => 'kualitas_buah', 'deskripsi' => 'Sebagian buah sudah memar.'];

        $this->actingAs($pesanan->user)->post($url, $data)->assertSessionHas('error');
        $this->assertDatabaseCount('komplain', 0);

        app(PesananService::class)->kirim($pesanan);
        $this->actingAs($pesanan->user)->get($url)->assertOk();
        $this->actingAs($pesanan->user)->post($url, $data)->assertSessionHas('success');
        $this->assertSame('dikomplain', $pesanan->fresh()->status->value);
        $this->actingAs($pesanan->user)->post($url, $data)->assertSessionHas('error');
        $this->assertDatabaseCount('komplain', 1);

        $komplain = $pesanan->komplain()->first();
        $admin = $this->admin();
        $this->actingAs($admin)->patch("/admin/komplain/{$komplain->id}", ['status' => 'selesai'])->assertSessionHasErrors('tanggapan');
        $this->actingAs($admin)->patch("/admin/komplain/{$komplain->id}", ['status' => 'selesai', 'tanggapan' => 'Kami minta maaf.'])->assertSessionHas('success');
        $this->assertSame('selesai', $pesanan->fresh()->status->value);
        $this->assertNotNull($pesanan->fresh()->selesai_pada);
        $this->actingAs($pesanan->user)->get('/pesanan/'.$pesanan->kode)->assertSee('Kami minta maaf.');
    }

    public function test_laporan_hanya_menghitung_pembayaran_lunas(): void
    {
        $lunas = $this->pesanan(jumlah: 3);
        $this->pesanan(jumlah: 5);
        app(PesananService::class)->kirim($lunas);
        app(PesananService::class)->tandaiLunas($lunas);
        $laporan = app(LaporanService::class);

        $this->assertSame($lunas->total, $laporan->omzetSejak($laporan->mulai('7')));
        $terlaris = $laporan->buahTerlaris('30');
        $this->assertCount(1, $terlaris);
        $this->assertSame(3, (int) $terlaris->first()->terjual);
        $grafik = $laporan->penjualanHarian('7');
        $this->assertCount(7, $grafik['data']);
        $this->assertSame($lunas->total, array_sum($grafik['data']));
        $this->assertSame(2, array_sum($laporan->jumlahPerStatus()));
    }
}
