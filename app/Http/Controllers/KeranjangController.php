<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanKeranjangRequest;
use App\Models\Buah;
use App\Models\Keranjang;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = auth()->user()->keranjang()->with('buah')->get();

        return view('keranjang.index', compact('items'));
    }

    public function store(SimpanKeranjangRequest $request)
    {
        $buah = Buah::findOrFail($request->buah_id);
        abort_unless($buah->tampil && $buah->stok > 0, 404);
        $item = Keranjang::firstOrNew(['user_id' => auth()->id(), 'buah_id' => $buah->id]);
        $item->jumlah = ($item->jumlah ?? 0) + $request->integer('jumlah');
        if ($item->jumlah > $buah->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia.']);
        } $item->save();

        return back()->with('success', 'Buah ditambahkan ke keranjang.');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        abort_unless($keranjang->user_id === auth()->id(), 403);
        $data = $request->validate(['jumlah' => 'required|integer|min:1']);
        abort_unless($data['jumlah'] <= $keranjang->buah->stok, 422);
        $keranjang->update($data);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Keranjang $keranjang)
    {
        abort_unless($keranjang->user_id === auth()->id(), 403);
        $keranjang->delete();

        return back()->with('success', 'Buah dihapus dari keranjang.');
    }
}
