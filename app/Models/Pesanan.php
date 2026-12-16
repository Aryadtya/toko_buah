<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = ['kode', 'user_id', 'alamat_id', 'alamat_teks', 'status', 'subtotal', 'total', 'catatan', 'batas_bayar', 'selesai_pada', 'notif_kirim'];

    protected $casts = ['status' => StatusPesanan::class, 'subtotal' => 'integer', 'total' => 'integer', 'batas_bayar' => 'datetime', 'selesai_pada' => 'datetime', 'notif_kirim' => 'boolean'];

    /** Satu-satunya daftar transisi status yang sah (PRD 8.2). */
    private const TRANSISI = [
        'menunggu_pembayaran' => ['diproses', 'dibatalkan'],
        'diproses' => ['dikirim', 'dibatalkan'],
        'dikirim' => ['selesai', 'dikomplain'],
        'selesai' => ['dikomplain'],
        'dikomplain' => ['selesai'],
        'dibatalkan' => [],
    ];

    public function bolehKe(StatusPesanan $tujuan): bool
    {
        return in_array($tujuan->value, self::TRANSISI[$this->status->value], true);
    }

    /**
     * Mengunci baris pesanan, memeriksa transisi, lalu menjalankan efek samping
     * dalam satu transaksi database.
     */
    public function ubahStatus(StatusPesanan $tujuan, ?callable $efek = null): void
    {
        DB::transaction(function () use ($tujuan, $efek) {
            $terbaru = static::query()->lockForUpdate()->findOrFail($this->getKey());
            $this->setRawAttributes($terbaru->getAttributes(), true);
            $this->unsetRelations();

            if (! $this->bolehKe($tujuan)) {
                throw new AturanBisnis("Pesanan berstatus \"{$this->status->label()}\" tidak bisa diubah menjadi \"{$tujuan->label()}\".");
            }

            $this->status = $tujuan;
            if ($efek) {
                $efek($this);
            }
            $this->save();
        }, 3);
    }

    public function adaKomplainTerbuka(): bool
    {
        return $this->komplain()->whereIn('status', ['baru', 'diproses'])->exists();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alamat()
    {
        return $this->belongsTo(Alamat::class)->withTrashed();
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
