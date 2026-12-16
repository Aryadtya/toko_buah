<?php

namespace App\Models;

use App\Enums\JenisKomplain;
use App\Enums\StatusKomplain;
use Illuminate\Database\Eloquent\Model;

class Komplain extends Model
{
    protected $table = 'komplain';

    protected $fillable = ['pesanan_id', 'jenis', 'deskripsi', 'foto_bukti', 'status', 'tanggapan', 'ditanggapi_pada'];

    protected $casts = ['jenis' => JenisKomplain::class, 'status' => StatusKomplain::class, 'ditanggapi_pada' => 'datetime'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
