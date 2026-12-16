<?php

namespace App\Enums;

enum LayananKurir: string
{
    case MAXIM = 'maxim';
    case GRAB = 'grab';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
