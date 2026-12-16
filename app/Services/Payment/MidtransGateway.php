<?php

namespace App\Services\Payment;

use App\Exceptions\AturanBisnis;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;

class MidtransGateway implements PaymentGateway
{
    public function buatTransaksi(Pesanan $pesanan): string
    {
        if (! config('services.midtrans.server_key')) {
            throw new AturanBisnis('Pembayaran online belum dikonfigurasi. Silakan hubungi toko.');
        }

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $pesanan->loadMissing('detailPesanan', 'pengiriman', 'user');

        $item = $pesanan->detailPesanan->map(fn ($d) => [
            'id' => (string) $d->buah_id,
            'price' => $d->harga_satuan,
            'quantity' => $d->jumlah,
            'name' => mb_substr($d->nama_buah, 0, 50),
        ])->push(['id' => 'ONGKIR', 'price' => $pesanan->pengiriman->ongkir, 'quantity' => 1, 'name' => 'Ongkos kirim']);

        try {
            return Snap::getSnapToken([
                'transaction_details' => ['order_id' => $pesanan->kode, 'gross_amount' => $pesanan->total],
                'item_details' => $item->all(),
                'customer_details' => [
                    'first_name' => $pesanan->user->name,
                    'email' => $pesanan->user->email,
                    'phone' => $pesanan->user->no_hp,
                ],
                'expiry' => [
                    'start_time' => $pesanan->created_at->format('Y-m-d H:i:s O'),
                    'unit' => 'minutes',
                    'duration' => config('toko.batas_bayar_menit'),
                ],
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal membuat transaksi Midtrans.', ['kode' => $pesanan->kode, 'jenis' => $e::class, 'status' => $e->getCode()]);

            throw new AturanBisnis('Layanan pembayaran sedang bermasalah. Coba lagi beberapa saat.');
        }
    }

    public function verifikasiNotifikasi(array $payload): bool
    {
        $kunci = (string) config('services.midtrans.server_key');

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $nama) {
            if (! isset($payload[$nama]) || ! is_string($payload[$nama])) {
                return false;
            }
        }

        return $kunci !== '' && hash_equals(
            hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$kunci),
            $payload['signature_key'],
        );
    }
}
