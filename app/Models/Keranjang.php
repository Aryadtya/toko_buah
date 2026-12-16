<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';

    protected $fillable = ['user_id', 'buah_id', 'jumlah'];

    protected $casts = ['jumlah' => 'integer'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buah()
    {
        return $this->belongsTo(Buah::class);
    }
}
