<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    public const JENIS = ['qris' => 'QRIS', 'transfer' => 'Transfer bank', 'ewallet' => 'E-wallet'];

    protected $table = 'metode_pembayaran';

    protected $fillable = ['jenis', 'nama', 'nomor', 'atas_nama', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];
}
