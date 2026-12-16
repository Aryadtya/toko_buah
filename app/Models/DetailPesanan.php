<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesanan';

    protected $fillable = ['pesanan_id', 'buah_id', 'nama_buah', 'satuan', 'jumlah', 'harga_satuan'];

    protected $casts = ['jumlah' => 'integer', 'harga_satuan' => 'integer'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function buah()
    {
        return $this->belongsTo(Buah::class)->withTrashed();
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'detail_id');
    }
}
