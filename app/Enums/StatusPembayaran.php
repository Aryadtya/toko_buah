<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case BELUM_DIBAYAR = 'belum_dibayar';
    case LUNAS = 'lunas';
    case KEDALUWARSA = 'kedaluwarsa';
    case GAGAL = 'gagal';
    case DIBATALKAN = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::BELUM_DIBAYAR => 'Belum dibayar', self::LUNAS => 'Lunas', self::KEDALUWARSA => 'Kedaluwarsa', self::GAGAL => 'Gagal', self::DIBATALKAN => 'Dibatalkan'
        };
    }
}
