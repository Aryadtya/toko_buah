<?php

namespace App\Enums;

enum JenisKomplain: string
{
    case KUALITAS_BUAH = 'kualitas_buah';
    case JUMLAH_KURANG = 'jumlah_kurang';
    case PENGIRIMAN = 'pengiriman';
    case LAINNYA = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::KUALITAS_BUAH => 'Kualitas buah', self::JUMLAH_KURANG => 'Jumlah kurang', self::PENGIRIMAN => 'Pengiriman', self::LAINNYA => 'Lainnya'
        };
    }
}
