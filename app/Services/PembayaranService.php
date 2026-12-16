<?php

namespace App\Services;

use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PembayaranService
{
    public function __construct(private PesananService $pesananService) {}

    /** Memetakan notifikasi gateway ke status aplikasi (PRD 11.4). Idempoten. */
    public function prosesNotifikasi(Pesanan $pesanan, array $data): void
    {
        $status = (string) ($data['transaction_status'] ?? '');
        $berhasil = $status === 'settlement' || ($status === 'capture' && ($data['fraud_status'] ?? '') === 'accept');

        DB::transaction(function () use ($pesanan, $data, $status, $berhasil) {
            $pesanan = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);

            if ($pesanan->status !== StatusPesanan::MENUNGGU_PEMBAYARAN) {
                if ($berhasil && $pesanan->status === StatusPesanan::DIBATALKAN) {
                    Log::warning('Pembayaran masuk untuk pesanan yang sudah dibatalkan; perlu refund manual.', ['kode' => $pesanan->kode]);
                }

                return;
            }

            $channel = isset($data['payment_type']) ? substr((string) $data['payment_type'], 0, 50) : null;

            if ($berhasil) {
                $this->lunasi($pesanan, $channel, isset($data['transaction_id']) ? substr((string) $data['transaction_id'], 0, 100) : null);
            } elseif ($status === 'pending' && $channel) {
                $pesanan->pembayaran->update(['channel' => $channel]);
            } elseif ($status === 'expire') {
                $this->pesananService->batalkan($pesanan, StatusPembayaran::KEDALUWARSA);
            } elseif (in_array($status, ['cancel', 'deny'], true)) {
                $this->pesananService->batalkan($pesanan, StatusPembayaran::GAGAL);
            }
        }, 3);
    }

    public function lunasi(Pesanan $pesanan, ?string $channel = null, ?string $referensi = null): void
    {
        $pesanan->ubahStatus(StatusPesanan::DIPROSES, function (Pesanan $p) use ($channel, $referensi) {
            $p->pembayaran->update([
                'status' => StatusPembayaran::LUNAS,
                'dibayar_pada' => now(),
                'channel' => $channel ?? $p->pembayaran->channel,
                'referensi_gateway' => $referensi,
            ]);
        });
    }
}
