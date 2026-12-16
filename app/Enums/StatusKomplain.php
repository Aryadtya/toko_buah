<?php

namespace App\Enums;

enum StatusKomplain: string
{
    case BARU = 'baru';
    case DIPROSES = 'diproses';
    case SELESAI = 'selesai';
    case DITOLAK = 'ditolak';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
