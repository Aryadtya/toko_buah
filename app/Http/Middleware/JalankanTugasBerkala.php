<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Vercel (paket gratis) hanya mengizinkan cron sekali sehari dan tidak punya `schedule:work`.
 * Jadi tugas berkala dijalankan saat ada pengunjung, dibatasi lewat cache (TUGAS_VIA_PERMINTAAN=true).
 */
class JalankanTugasBerkala
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('toko.tugas_via_permintaan')) {
            try {
                if (Cache::add('tugas:pesanan-kedaluwarsa', 1, 60)) {
                    Artisan::call('pesanan:kedaluwarsa');
                }
                if (Cache::add('tugas:pesanan-selesai-otomatis', 1, 3600)) {
                    Artisan::call('pesanan:selesai-otomatis');
                }
            } catch (Throwable $e) {
                report($e); // Kegagalan tugas tidak boleh merusak halaman.
            }
        }

        return $next($request);
    }
}
