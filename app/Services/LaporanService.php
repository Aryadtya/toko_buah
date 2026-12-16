<?php

namespace App\Services;

use App\Enums\StatusKomplain;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Models\Buah;
use App\Models\DetailPesanan;
use App\Models\Komplain;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Penjualan = pesanan yang pembayarannya lunas, dihitung menurut tanggal bayar. */
class LaporanService
{
    public const PERIODE = ['7' => '7 hari', '30' => '30 hari', 'bulan' => 'Bulan ini'];

    public function mulai(string $periode): CarbonImmutable
    {
        $hariIni = CarbonImmutable::today();

        return match ($periode) {
            '7' => $hariIni->subDays(6),
            'bulan' => $hariIni->startOfMonth(),
            default => $hariIni->subDays(29),
        };
    }

    public function omzetSejak(CarbonImmutable $mulai): int
    {
        return (int) Pembayaran::where('status', StatusPembayaran::LUNAS)->where('dibayar_pada', '>=', $mulai)->sum('jumlah');
    }

    public function jumlahPerStatus(): array
    {
        $hitung = Pesanan::query()->selectRaw('status, count(*) as jumlah')->groupBy('status')->toBase()->pluck('jumlah', 'status');

        return collect(StatusPesanan::cases())->mapWithKeys(fn ($s) => [$s->value => (int) ($hitung[$s->value] ?? 0)])->all();
    }

    public function komplainBaru(): int
    {
        return Komplain::where('status', StatusKomplain::BARU)->count();
    }

    /** Data grafik: satu titik per hari, termasuk hari tanpa penjualan. */
    public function penjualanHarian(string $periode): array
    {
        $mulai = $this->mulai($periode);
        $per = Pembayaran::where('status', StatusPembayaran::LUNAS)->where('dibayar_pada', '>=', $mulai)
            ->selectRaw('date(dibayar_pada) as tgl, sum(jumlah) as total')->groupBy('tgl')->toBase()->pluck('total', 'tgl');

        $label = [];
        $data = [];
        for ($t = $mulai; $t <= CarbonImmutable::today(); $t = $t->addDay()) {
            $label[] = $t->locale('id')->translatedFormat('d M');
            $data[] = (int) ($per[$t->toDateString()] ?? 0);
        }

        return ['label' => $label, 'data' => $data];
    }

    public function buahTerlaris(string $periode, int $batas = 5): Collection
    {
        $mulai = $this->mulai($periode);

        return DetailPesanan::query()
            ->selectRaw('buah_id, max(nama_buah) as nama_buah, sum(jumlah) as terjual')
            ->whereHas('pesanan.pembayaran', fn ($q) => $q->where('status', StatusPembayaran::LUNAS)->where('dibayar_pada', '>=', $mulai))
            ->groupBy('buah_id')->orderByDesc('terjual')->limit($batas)->get();
    }

    public function stokMenipis(): Collection
    {
        return Buah::where('stok', '<=', config('toko.stok_menipis'))->orderBy('stok')->get();
    }
}
