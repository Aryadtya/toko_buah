<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Buah extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'buah';

    protected $fillable = ['kategori_id', 'nama', 'slug', 'deskripsi', 'harga', 'satuan', 'stok', 'foto', 'tampil'];

    protected $casts = ['harga' => 'integer', 'stok' => 'integer', 'tampil' => 'boolean'];

    /** Slug unik dari nama, termasuk terhadap buah yang sudah dihapus. */
    public static function buatSlug(string $nama, ?int $kecuali = null): string
    {
        $dasar = Str::limit(Str::slug($nama) ?: 'buah', 150, '');
        $slug = $dasar;
        for ($i = 2; static::withTrashed()->where('slug', $slug)->when($kecuali, fn ($q) => $q->whereKeyNot($kecuali))->exists(); $i++) {
            $slug = "{$dasar}-{$i}";
        }

        return $slug;
    }

    /** Rata-rata bintang dan jumlah ulasan, hanya ulasan yang tampil. */
    public function scopeDenganRating(Builder $query): void
    {
        $tampil = fn ($q) => $q->where('ulasan.tampil', true);
        $query->withAvg(['ulasan' => $tampil], 'rating')->withCount(['ulasan' => $tampil]);
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    /** Gambar pengganti bila buah belum punya foto. */
    public function emoji(): string
    {
        $peta = ['pisang' => '🍌', 'jeruk' => '🍊', 'mangga' => '🥭', 'apel' => '🍎', 'anggur' => '🍇', 'semangka' => '🍉', 'melon' => '🍈', 'nanas' => '🍍', 'stroberi' => '🍓', 'pir' => '🍐', 'kiwi' => '🥝', 'lemon' => '🍋', 'ceri' => '🍒', 'kelapa' => '🥥', 'alpukat' => '🥑', 'persik' => '🍑', 'pepaya' => '🥭', 'jambu' => '🍐'];
        foreach ($peta as $kata => $emoji) {
            if (preg_match('/\b'.$kata.'\b/i', $this->nama)) {
                return $emoji;
            }
        }

        return '🍏';
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class);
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
