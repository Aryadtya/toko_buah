<?php

namespace App\Models;

use App\Enums\MetodeBayar;
use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = ['pesanan_id', 'metode', 'channel', 'jumlah', 'status', 'referensi_gateway', 'snap_token', 'dibayar_pada'];

    protected $casts = ['metode' => MetodeBayar::class, 'status' => StatusPembayaran::class, 'jumlah' => 'integer', 'dibayar_pada' => 'datetime'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
