<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alamat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'alamat';

    protected $fillable = ['user_id', 'penerima', 'no_hp', 'alamat_lengkap', 'kota', 'kode_pos', 'is_utama'];

    protected $casts = ['is_utama' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
