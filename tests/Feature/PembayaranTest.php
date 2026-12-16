<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Services\Payment\PaymentGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private const KUNCI = 'kunci-uji';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.midtrans.server_key' => self::KUNCI]);
    }

    private function notifikasi(Pesanan $pesanan, string $status, ?string $signature = null): array
    {
        $gross = $pesanan->total.'.00';

        return [
            'order_id' => $pesanan->kode,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => $status,
            'payment_type' => 'qris',
            'transaction_id' => 'trx-1',
            'signature_key' => $signature ?? hash('sha512', $pesanan->kode.'200'.$gross.self::KUNCI),
        ];
    }

    public function test_signature_salah_ditolak(): void
    {
        $pesanan = $this->pesanan('online');

        $this->postJson('/midtrans/notification', $this->notifikasi($pesanan, 'settlement', 'palsu'))->assertForbidden();
        $this->assertSame('menunggu_pembayaran', $pesanan->fresh()->status->value);
    }

    public function test_settlement_melunasi_dan_notifikasi_ganda_tidak_berpengaruh(): void
    {
        $pesanan = $this->pesanan('online');

        $this->postJson('/midtrans/notification', $this->notifikasi($pesanan, 'settlement'))->assertOk();
        $pesanan->refresh();
        $this->assertSame('diproses', $pesanan->status->value);
        $this->assertSame('lunas', $pesanan->pembayaran->status->value);
        $this->assertSame('qris', $pesanan->pembayaran->channel);
        $dibayar = $pesanan->pembayaran->dibayar_pada;

        $this->travel(1)->hours();
        $this->postJson('/midtrans/notification', $this->notifikasi($pesanan, 'settlement'))->assertOk();
        $this->postJson('/midtrans/notification', $this->notifikasi($pesanan, 'expire'))->assertOk();
        $this->assertSame('diproses', $pesanan->fresh()->status->value);
        $this->assertEquals($dibayar, $pesanan->pembayaran->fresh()->dibayar_pada);
    }

    public function test_expire_membatalkan_dan_mengembalikan_stok_sekali(): void
    {
        $pesanan = $this->pesanan('online', jumlah: 4);
        $buah = $pesanan->detailPesanan->first()->buah;
        $this->assertSame(6, $buah->fresh()->stok);

        $this->postJson('/midtrans/notification', $this->notifikasi($pesanan, 'expire'))->assertOk();
        $this->postJson('/midtrans/notification', $this->notifikasi($pesanan, 'expire'))->assertOk();

        $this->assertSame('dibatalkan', $pesanan->fresh()->status->value);
        $this->assertSame('kedaluwarsa', $pesanan->pembayaran->fresh()->status->value);
        $this->assertSame(10, $buah->fresh()->stok);
    }

    public function test_jumlah_tidak_cocok_diabaikan_dan_kode_asing_404(): void
    {
        $pesanan = $this->pesanan('online');
        $data = $this->notifikasi($pesanan, 'settlement');
        $data['gross_amount'] = '1.00';
        $data['signature_key'] = hash('sha512', $pesanan->kode.'2001.00'.self::KUNCI);
        $this->postJson('/midtrans/notification', $data)->assertOk();
        $this->assertSame('menunggu_pembayaran', $pesanan->fresh()->status->value);

        $data['order_id'] = 'TB-TIDAK-ADA';
        $data['signature_key'] = hash('sha512', 'TB-TIDAK-ADA2001.00'.self::KUNCI);
        $this->postJson('/midtrans/notification', $data)->assertNotFound();
    }

    public function test_token_bayar_dibuat_sekali_lalu_dipakai_ulang(): void
    {
        $gateway = $this->mock(PaymentGateway::class);
        $gateway->shouldReceive('buatTransaksi')->once()->andReturn('token-uji');
        $pesanan = $this->pesanan('online');

        foreach (range(1, 2) as $i) {
            $this->actingAs($pesanan->user)->postJson("/pesanan/{$pesanan->kode}/bayar")->assertOk()->assertJson(['snap_token' => 'token-uji']);
        }
    }

    public function test_perintah_kedaluwarsa_membatalkan_pesanan_lewat_batas(): void
    {
        $lewat = $this->pesanan('online', jumlah: 3);
        $belum = $this->pesanan('online');
        $lewat->update(['batas_bayar' => now()->subMinute()]);

        $this->artisan('pesanan:kedaluwarsa')->assertSuccessful();
        $this->artisan('pesanan:kedaluwarsa')->assertSuccessful();

        $this->assertSame('dibatalkan', $lewat->fresh()->status->value);
        $this->assertSame(10, $lewat->detailPesanan->first()->buah->fresh()->stok);
        $this->assertSame('menunggu_pembayaran', $belum->fresh()->status->value);
    }

    public function test_simulasi_bayar_hanya_di_local(): void
    {
        $pesanan = $this->pesanan('online');
        $this->artisan('toko:simulasi-bayar', ['kode' => $pesanan->kode])->assertFailed();

        $this->app['env'] = 'local';
        $this->artisan('toko:simulasi-bayar', ['kode' => $pesanan->kode])->assertSuccessful();
        $this->assertSame('diproses', $pesanan->fresh()->status->value);
    }
}
