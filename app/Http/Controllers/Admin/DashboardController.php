<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, LaporanService $laporan)
    {
        $periode = $request->string('periode')->value();
        $periode = array_key_exists($periode, LaporanService::PERIODE) ? $periode : '30';

        return view('admin.dashboard', [
            'periode' => $periode,
            'omzetHariIni' => $laporan->omzetSejak(CarbonImmutable::today()),
            'omzetBulanIni' => $laporan->omzetSejak(CarbonImmutable::today()->startOfMonth()),
            'perStatus' => $laporan->jumlahPerStatus(),
            'komplainBaru' => $laporan->komplainBaru(),
            'grafik' => $laporan->penjualanHarian($periode),
            'terlaris' => $laporan->buahTerlaris($periode),
            'menipis' => $laporan->stokMenipis(),
        ]);
    }
}
