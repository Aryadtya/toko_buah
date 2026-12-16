<?php

namespace App\Services;

use App\Exceptions\AturanBisnis;
use App\Models\Buah;
use App\Models\Pesanan;

class StokService
{
    /** Harus dipanggil di dalam transaksi; mengunci baris buah. */
    public function kurangi(int $buahId, int $jumlah, string $nama): Buah
    {
        $buah = Buah::query()->lockForUpdate()->find($buahId);

        if (! $buah || ! $buah->tampil || $buah->stok < $jumlah) {
            $sisa = $buah && $buah->tampil ? $buah->stok : 0;
            throw new AturanBisnis("Stok {$nama} tidak mencukupi (tersisa {$sisa}).");
        }

        $buah->decrement('stok', $jumlah);

        return $buah;
    }

    /**
     * Dipanggil hanya saat transisi ke "dibatalkan". Karena transisi itu hanya bisa
     * terjadi sekali per pesanan (baris dikunci), stok tidak pernah kembali dua kali.
     */
    public function kembalikan(Pesanan $pesanan): void
    {
        foreach ($pesanan->detailPesanan()->orderBy('buah_id')->get() as $detail) {
            Buah::withTrashed()->whereKey($detail->buah_id)->lockForUpdate()->increment('stok', $detail->jumlah);
        }
    }
}
