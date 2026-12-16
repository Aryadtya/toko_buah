<?php

namespace App\Http\Controllers;

use App\Exceptions\AturanBisnis;
use App\Http\Requests\CheckoutRequest;
use App\Models\Buah;
use App\Models\Keranjang;
use App\Models\MetodePembayaran;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();
        $beli = null;

        if ($request->filled('beli')) {
            $buah = Buah::where('tampil', true)->findOrFail($request->integer('beli'));
            if ($buah->stok < 1) {
                return redirect()->route('katalog.show', $buah->slug)->with('error', 'Stok buah ini sedang habis.');
            }
            $beli = ['buah_id' => $buah->id, 'jumlah' => min(max($request->integer('jumlah', 1), 1), $buah->stok)];
            $items = collect([(new Keranjang($beli))->setRelation('buah', $buah)]);
        } else {
            $items = $user->keranjang()->with('buah')->oldest('id')->get();
        }

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        $alamat = $user->alamat()->orderByDesc('is_utama')->latest()->get();
        if ($alamat->isEmpty()) {
            $request->session()->put('checkout_kembali', $request->fullUrl());

            return redirect()->route('alamat.create')->with('error', 'Tambahkan alamat terlebih dahulu.');
        }

        if ($items->contains(fn ($i) => ! $i->buah || ! $i->buah->tampil || $i->jumlah > $i->buah->stok)) {
            return redirect()->route('keranjang.index')->with('error', 'Sesuaikan keranjang: ada buah yang stoknya kurang atau tidak tersedia.');
        }

        return view('checkout.create', [
            'items' => $items,
            'alamat' => $alamat,
            'beli' => $beli,
            'subtotal' => $items->sum(fn ($i) => $i->buah->harga * $i->jumlah),
            'rekening' => MetodePembayaran::where('aktif', true)->orderBy('id')->get()->groupBy('jenis'),
            'midtrans' => (bool) config('services.midtrans.server_key'),
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $service)
    {
        try {
            $pesanan = $service->buatPesanan($request->user(), $request->validated());
        } catch (AturanBisnis $e) {
            return $request->filled('beli_buah_id')
                ? back()->with('error', $e->getMessage())
                : redirect()->route('keranjang.index')->with('error', $e->getMessage());
        }

        return redirect()->route('pesanan.show', $pesanan->kode)->with('success', 'Pesanan berhasil dibuat.')->with('pesanan_baru', true);
    }
}
