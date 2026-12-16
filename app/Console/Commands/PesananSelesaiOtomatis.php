<?php

namespace App\Console\Commands;

use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Console\Command;

class PesananSelesaiOtomatis extends Command
{
    protected $signature = 'pesanan:selesai-otomatis';

    protected $description = 'Selesaikan pesanan dikirim yang sudah lewat batas konfirmasi';

    public function handle(PesananService $service): int
    {
        $batas = now()->subDays(config('toko.selesai_otomatis_hari'));
        $jumlah = 0;
        $query = Pesanan::where('status', StatusPesanan::DIKIRIM)
            ->whereHas('pengiriman', fn ($q) => $q->where('dikirim_pada', '<', $batas));

        foreach ($query->lazyById() as $pesanan) {
            try {
                $service->selesaikan($pesanan);
                $jumlah++;
            } catch (AturanBisnis) {
                // Status sudah berubah.
            }
        }

        $this->info("{$jumlah} pesanan diselesaikan.");

        return self::SUCCESS;
    }
}
