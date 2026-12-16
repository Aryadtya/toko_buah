<?php

namespace App\Models;

use App\Enums\MetodeBayar;
use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = ['pesanan_id', 'metode', 'channel', 'jumlah', 'status', 'referensi_gateway', 'snap_token', 'dibayar_pada', 'tujuan_nama', 'tujuan_nomor', 'tujuan_atas_nama', 'kode_qr', 'dilaporkan_pada'];

    protected $casts = ['metode' => MetodeBayar::class, 'status' => StatusPembayaran::class, 'jumlah' => 'integer', 'dibayar_pada' => 'datetime', 'dilaporkan_pada' => 'datetime'];

    /** Dibayar langsung ke rekening toko (bukan lewat Midtrans), jadi dikonfirmasi admin. */
    public function manual(): bool
    {
        return $this->metode === MetodeBayar::ONLINE && $this->tujuan_nomor !== null;
    }

    /** Isi QR simulasi: unik per pesanan dan sengaja bukan format QRIS asli. */
    public function isiQr(): string
    {
        return "DEMO TOKO BUAH - BUKAN QRIS ASLI\nPesanan: {$this->pesanan->kode}\nNominal: ".rupiah($this->jumlah)
            ."\nTujuan: {$this->tujuan_atas_nama} ({$this->tujuan_nomor})\nKode: {$this->kode_qr}";
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
