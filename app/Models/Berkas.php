<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** File unggahan yang disimpan di database (dipakai saat FOTO_DISK=database). */
class Berkas extends Model
{
    protected $table = 'berkas';

    protected $fillable = ['path', 'mime', 'ukuran', 'isi'];
}
