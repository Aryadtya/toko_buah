<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    use HasFactory;

    protected $table = 'ulasan';

    protected $fillable = ['detail_id', 'rating', 'komentar', 'tampil'];

    protected $casts = ['rating' => 'integer', 'tampil' => 'boolean'];

    public function detail()
    {
        return $this->belongsTo(DetailPesanan::class, 'detail_id');
    }
}
