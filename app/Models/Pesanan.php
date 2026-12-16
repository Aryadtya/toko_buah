<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = ['kode', 'user_id', 'alamat_id', 'alamat_teks', 'status', 'subtotal', 'total', 'catatan', 'batas_bayar', 'selesai_pada'];

    protected $casts = ['status' => StatusPesanan::class, 'subtotal' => 'integer', 'total' => 'integer', 'batas_bayar' => 'datetime', 'selesai_pada' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alamat()
    {
        return $this->belongsTo(Alamat::class);
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function pengiriman()
    {
        return $this->hasOne(Pengiriman::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function komplain()
    {
        return $this->hasMany(Komplain::class);
    }
}
