<?php

namespace App\Http\Controllers;

use App\Exceptions\AturanBisnis;
use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;

class CheckoutController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        $items = $user->keranjang()->with('buah')->oldest('id')->get();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        $alamat = $user->alamat()->orderByDesc('is_utama')->latest()->get();
        if ($alamat->isEmpty()) {
            return redirect()->route('alamat.create')->with('error', 'Tambahkan alamat terlebih dahulu.');
        }

        if ($items->contains(fn ($i) => ! $i->buah || ! $i->buah->tampil || $i->jumlah > $i->buah->stok)) {
            return redirect()->route('keranjang.index')->with('error', 'Sesuaikan keranjang: ada buah yang stoknya kurang atau tidak tersedia.');
        }

        return view('checkout.create', [
            'items' => $items,
            'alamat' => $alamat,
            'subtotal' => $items->sum(fn ($i) => $i->buah->harga * $i->jumlah),
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $service)
    {
        try {
            $pesanan = $service->buatPesanan($request->user(), $request->validated());
        } catch (AturanBisnis $e) {
            return redirect()->route('keranjang.index')->with('error', $e->getMessage());
        }

        return redirect()->route('pesanan.show', $pesanan->kode)->with('success', 'Pesanan berhasil dibuat.')->with('pesanan_baru', true);
    }
}
