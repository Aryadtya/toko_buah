<?php

namespace App\Services;

use App\Enums\MetodeBayar;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use App\Models\Keranjang;
use App\Models\MetodePembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(private StokService $stok) {}

    /**
     * Membuat pesanan lengkap dalam satu transaksi. Harga selalu dari database.
     * Bila ada beli_buah_id ("Beli sekarang"), hanya buah itu yang dibeli dan keranjang dibiarkan.
     */
    public function buatPesanan(User $user, array $data): Pesanan
    {
        return DB::transaction(function () use ($user, $data) {
            // Mengunci pengguna agar klik ganda tidak membuat dua pesanan.
            User::query()->whereKey($user->id)->lockForUpdate()->first();

            $langsung = ! empty($data['beli_buah_id']);
            $items = $langsung
                ? collect([(new Keranjang(['buah_id' => $data['beli_buah_id'], 'jumlah' => $data['beli_jumlah']]))->load('buah')])
                : $user->keranjang()->with('buah')->orderBy('buah_id')->get();
            if ($items->isEmpty()) {
                throw new AturanBisnis('Keranjang masih kosong.');
            }

            $alamat = $user->alamat()->findOrFail($data['alamat_id']);
            $subtotal = 0;
            $detail = [];

            foreach ($items as $item) {
                $buah = $this->stok->kurangi($item->buah_id, $item->jumlah, $item->buah->nama ?? 'buah yang sudah dihapus');
                $subtotal += $buah->harga * $item->jumlah;
                $detail[] = [
                    'buah_id' => $buah->id,
                    'nama_buah' => $buah->nama,
                    'satuan' => $buah->satuan,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $buah->harga,
                ];
            }

            $ongkir = (int) config('toko.ongkir.'.$data['layanan']);
            $online = $data['metode'] === MetodeBayar::ONLINE->value;

            $tujuan = $online && ! empty($data['rekening_id'])
                ? MetodePembayaran::where('aktif', true)->find($data['rekening_id'])
                : null;
            if (! empty($data['rekening_id']) && $online && ! $tujuan) {
                throw new AturanBisnis('Metode pembayaran itu sudah tidak tersedia. Silakan pilih yang lain.');
            }

            $pesanan = Pesanan::create([
                'kode' => 'TB-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'user_id' => $user->id,
                'alamat_id' => $alamat->id,
                'alamat_teks' => trim("{$alamat->penerima} ({$alamat->no_hp})\n{$alamat->alamat_lengkap}\n{$alamat->kota} {$alamat->kode_pos}"),
                'status' => $online ? StatusPesanan::MENUNGGU_PEMBAYARAN : StatusPesanan::DIPROSES,
                'subtotal' => $subtotal,
                'total' => $subtotal + $ongkir,
                'catatan' => $data['catatan'] ?? null,
                'batas_bayar' => $online ? now()->addMinutes(config('toko.batas_bayar_menit')) : null,
            ]);

            $pesanan->detailPesanan()->createMany($detail);
            $pesanan->pengiriman()->create(['layanan' => $data['layanan'], 'ongkir' => $ongkir]);
            $pesanan->pembayaran()->create([
                'metode' => $data['metode'],
                'jumlah' => $pesanan->total,
                'status' => StatusPembayaran::BELUM_DIBAYAR,
                'channel' => $tujuan?->jenis,
                'tujuan_nama' => $tujuan?->nama,
                'tujuan_nomor' => $tujuan?->nomor,
                'tujuan_atas_nama' => $tujuan?->atas_nama,
                'kode_qr' => $tujuan?->jenis === 'qris' ? Str::upper(Str::random(16)) : null,
            ]);
            if (! $langsung) {
                $user->keranjang()->delete();
            }

            return $pesanan;
        }, 3);
    }
}
