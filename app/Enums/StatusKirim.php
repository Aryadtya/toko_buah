<?php

namespace App\Enums;

enum StatusKirim: string
{
    case BELUM_DIPESAN = 'belum_dipesan';
    case KURIR_DIPESAN = 'kurir_dipesan';
    case DALAM_PERJALANAN = 'dalam_perjalanan';
    case TERKIRIM = 'terkirim';

    public function label(): string
    {
        return match ($this) {
            self::BELUM_DIPESAN => 'Belum dipesan', self::KURIR_DIPESAN => 'Kurir dipesan', self::DALAM_PERJALANAN => 'Dalam perjalanan', self::TERKIRIM => 'Terkirim'
        };
    }
}
