<?php

namespace App\Models;

use App\Enums\LayananKurir;
use App\Enums\StatusKirim;
use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';

    protected $fillable = ['pesanan_id', 'layanan', 'ongkir', 'status_kirim', 'no_referensi', 'catatan_kurir', 'dikirim_pada', 'diterima_pada'];

    protected $casts = ['layanan' => LayananKurir::class, 'status_kirim' => StatusKirim::class, 'dikirim_pada' => 'datetime', 'diterima_pada' => 'datetime'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
