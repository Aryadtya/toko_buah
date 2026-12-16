<?php

use Carbon\CarbonInterface;

if (! function_exists('rupiah')) {
    function rupiah(int $angka): string
    {
        return 'Rp '.number_format($angka, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    /** Format "20 Des 2026, 14:30" sesuai zona waktu aplikasi. */
    function tanggal(?CarbonInterface $waktu): string
    {
        return $waktu ? $waktu->timezone(config('app.timezone'))->locale('id')->translatedFormat('d M Y, H:i') : '-';
    }
}
