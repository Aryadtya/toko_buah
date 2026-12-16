<?php

namespace App\Services;

use App\Enums\MetodeBayar;
use App\Enums\StatusKirim;
use App\Enums\StatusKomplain;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use App\Models\Komplain;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

/** Aksi pada pesanan; aturan transisinya ada di Pesanan::ubahStatus(). */
class PesananService
{
    public function __construct(private StokService $stok) {}

    public function batalkan(Pesanan $pesanan, StatusPembayaran $statusBayar = StatusPembayaran::DIBATALKAN): void
    {
        $pesanan->ubahStatus(StatusPesanan::DIBATALKAN, function (Pesanan $p) use ($statusBayar) {
            $this->stok->kembalikan($p);

            if ($p->pembayaran->status === StatusPembayaran::LUNAS) {
                $p->catatan = trim($p->catatan."\n[Sistem] Pesanan lunas dibatalkan: refund manual ".rupiah($p->total).' diperlukan.');
            } else {
                $p->pembayaran->update(['status' => $statusBayar]);
            }
        });
    }

    public function kirim(Pesanan $pesanan): void
    {
        $pesanan->ubahStatus(StatusPesanan::DIKIRIM, function (Pesanan $p) {
            $p->pengiriman->update(['status_kirim' => StatusKirim::DALAM_PERJALANAN, 'dikirim_pada' => now()]);
        });
    }

    public function selesaikan(Pesanan $pesanan): void
    {
        DB::transaction(function () use ($pesanan) {
            $terbaru = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            if ($terbaru->status !== StatusPesanan::DIKIRIM) {
                throw new AturanBisnis('Hanya pesanan yang sedang dikirim yang bisa dikonfirmasi diterima.');
            }

            $pesanan->ubahStatus(StatusPesanan::SELESAI, function (Pesanan $p) {
                $p->selesai_pada = now();
                $p->pengiriman->update(['status_kirim' => StatusKirim::TERKIRIM, 'diterima_pada' => now()]);
            });
        });
    }

    public function ajukanKomplain(Pesanan $pesanan, array $data): Komplain
    {
        return DB::transaction(function () use ($pesanan, $data) {
            $komplain = null;
            $pesanan->ubahStatus(StatusPesanan::DIKOMPLAIN, function (Pesanan $p) use ($data, &$komplain) {
                if ($p->adaKomplainTerbuka()) {
                    throw new AturanBisnis('Masih ada komplain yang belum selesai.');
                }
                $komplain = $p->komplain()->create($data + ['status' => StatusKomplain::BARU]);
            });

            return $komplain;
        });
    }

    public function tanggapiKomplain(Komplain $komplain, StatusKomplain $status, ?string $tanggapan): void
    {
        DB::transaction(function () use ($komplain, $status, $tanggapan) {
            $komplain = Komplain::query()->lockForUpdate()->findOrFail($komplain->id);
            $ditutup = [StatusKomplain::SELESAI, StatusKomplain::DITOLAK];
            if (in_array($komplain->status, $ditutup, true)) {
                throw new AturanBisnis('Komplain ini sudah ditutup.');
            }

            $komplain->update(['status' => $status, 'tanggapan' => $tanggapan, 'ditanggapi_pada' => now()]);

            if (in_array($status, $ditutup, true)) {
                $komplain->pesanan->ubahStatus(StatusPesanan::SELESAI, function (Pesanan $p) {
                    $p->selesai_pada ??= now();
                    $p->pengiriman->update([
                        'status_kirim' => StatusKirim::TERKIRIM,
                        'diterima_pada' => $p->pengiriman->diterima_pada ?? now(),
                    ]);
                });
            }
        });
    }

    /** COD: hanya setelah buah dikirim (PRD 8.3). */
    public function tandaiLunas(Pesanan $pesanan): void
    {
        DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            $bayar = $pesanan->pembayaran;

            if ($bayar->metode !== MetodeBayar::COD
                || $bayar->status !== StatusPembayaran::BELUM_DIBAYAR
                || ! in_array($pesanan->status, [StatusPesanan::DIKIRIM, StatusPesanan::SELESAI], true)) {
                throw new AturanBisnis('Pesanan ini belum bisa ditandai lunas.');
            }

            $bayar->update(['status' => StatusPembayaran::LUNAS, 'dibayar_pada' => now()]);
        });
    }
}
