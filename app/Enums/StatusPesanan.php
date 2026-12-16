<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    case DIPROSES = 'diproses';
    case DIKIRIM = 'dikirim';
    case SELESAI = 'selesai';
    case DIBATALKAN = 'dibatalkan';
    case DIKOMPLAIN = 'dikomplain';

    public function label(): string
    {
        return match ($this) {
            self::MENUNGGU_PEMBAYARAN => 'Menunggu pembayaran', self::DIPROSES => 'Diproses', self::DIKIRIM => 'Dikirim', self::SELESAI => 'Selesai', self::DIBATALKAN => 'Dibatalkan', self::DIKOMPLAIN => 'Dikomplain'
        };
    }
}
