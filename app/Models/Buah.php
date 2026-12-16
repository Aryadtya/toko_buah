<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Buah extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'buah';

    protected $fillable = ['kategori_id', 'nama', 'slug', 'deskripsi', 'harga', 'satuan', 'stok', 'foto', 'tampil'];

    protected $casts = ['harga' => 'integer', 'stok' => 'integer', 'tampil' => 'boolean'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function ulasan()
    {
        return $this->hasManyThrough(Ulasan::class, DetailPesanan::class, 'buah_id', 'detail_id');
    }
}
