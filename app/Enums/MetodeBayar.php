<?php

namespace App\Enums;

enum MetodeBayar: string
{
    case ONLINE = 'online';
    case COD = 'cod';

    public function label(): string
    {
        return $this === self::ONLINE ? 'Pembayaran online' : 'Bayar di tempat (COD)';
    }
}
