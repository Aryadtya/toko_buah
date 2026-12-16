<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Info toko yang tampil di footer, bisa diubah admin. */
class Pengaturan extends Model
{
    public const BAWAAN = [
        'alamat' => 'Jl. Contoh Pasar Buah No. 1, Kota Gorontalo',
        'jam_buka' => 'Setiap hari, 07.00 - 21.00 WITA',
        'whatsapp' => '',
        'instagram' => '',
        'facebook' => '',
        'tiktok' => '',
    ];

    protected $table = 'pengaturan';

    protected $primaryKey = 'kunci';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['kunci', 'nilai'];

    public static function semua(): array
    {
        $tersimpan = static::pluck('nilai', 'kunci')->all();

        return array_merge(self::BAWAAN, array_map(fn ($v) => (string) $v, $tersimpan));
    }
}
