<?php

namespace App\Console\Commands;

use App\Exceptions\AturanBisnis;
use App\Models\Pesanan;
use App\Services\PembayaranService;
use Illuminate\Console\Command;

class SimulasiBayar extends Command
{
    protected $signature = 'toko:simulasi-bayar {kode}';

    protected $description = 'Tandai pesanan online lunas tanpa gateway (khusus APP_ENV=local)';

    public function handle(PembayaranService $service): int
    {
        if (! app()->environment('local')) {
            $this->error('Perintah ini hanya untuk APP_ENV=local.');

            return self::FAILURE;
        }

        $pesanan = Pesanan::where('kode', $this->argument('kode'))->first();
        if (! $pesanan) {
            $this->error('Pesanan tidak ditemukan.');

            return self::FAILURE;
        }

        try {
            $service->lunasi($pesanan, 'simulasi', 'SIM-'.$pesanan->kode);
        } catch (AturanBisnis $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info("Pesanan {$pesanan->kode} ditandai lunas.");

        return self::SUCCESS;
    }
}
