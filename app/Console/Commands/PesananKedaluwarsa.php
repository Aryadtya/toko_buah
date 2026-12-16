<?php

namespace App\Console\Commands;

use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Console\Command;

class PesananKedaluwarsa extends Command
{
    protected $signature = 'pesanan:kedaluwarsa';

    protected $description = 'Batalkan pesanan yang lewat batas bayar dan kembalikan stok';

    public function handle(PesananService $service): int
    {
        $jumlah = 0;
        $query = Pesanan::where('status', StatusPesanan::MENUNGGU_PEMBAYARAN)->where('batas_bayar', '<', now())
            // Pesanan yang sudah dilaporkan dibayar menunggu keputusan admin.
            ->whereHas('pembayaran', fn ($q) => $q->whereNull('dilaporkan_pada'));

        foreach ($query->lazyById() as $pesanan) {
            try {
                $service->batalkan($pesanan, StatusPembayaran::KEDALUWARSA);
                $jumlah++;
            } catch (AturanBisnis) {
                // Status sudah berubah (misalnya baru saja dibayar).
            }
        }

        $this->info("{$jumlah} pesanan kedaluwarsa dibatalkan.");

        return self::SUCCESS;
    }
}
