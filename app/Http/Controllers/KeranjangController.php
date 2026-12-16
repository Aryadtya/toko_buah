<?php

namespace App\Http\Controllers;

use App\Exceptions\AturanBisnis;
use App\Http\Requests\SimpanKeranjangRequest;
use App\Http\Requests\UbahKeranjangRequest;
use App\Models\Buah;
use App\Models\Keranjang;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = auth()->user()->keranjang()->with('buah')->oldest('id')->get();

        return view('keranjang.index', [
            'items' => $items,
            'subtotal' => $items->sum(fn ($i) => ($i->buah->harga ?? 0) * $i->jumlah),
            'bermasalah' => $items->contains(fn ($i) => ! $i->buah || ! $i->buah->tampil || $i->jumlah > $i->buah->stok),
        ]);
    }

    public function store(SimpanKeranjangRequest $request)
    {
        $buah = DB::transaction(function () use ($request) {
            User::query()->whereKey($request->user()->id)->lockForUpdate()->first();
            $buah = Buah::findOrFail($request->integer('buah_id'));

            if (! $buah->tampil || $buah->stok < 1) {
                throw new AturanBisnis("{$buah->nama} sedang tidak tersedia.");
            }

            $item = Keranjang::firstOrNew(['user_id' => $request->user()->id, 'buah_id' => $buah->id]);
            $item->jumlah = ($item->jumlah ?? 0) + $request->integer('jumlah');

            if ($item->jumlah > $buah->stok) {
                throw new AturanBisnis("Jumlah melebihi stok {$buah->nama} (tersisa {$buah->stok}).");
            }
            $item->save();

            return $buah;
        });

        return back()->with('success', "{$buah->nama} ditambahkan ke keranjang.")->with('keranjang_bertambah', true);
    }

    public function update(UbahKeranjangRequest $request, Keranjang $keranjang)
    {
        $keranjang->update($request->validated());

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Keranjang $keranjang)
    {
        abort_unless($keranjang->user_id === auth()->id(), 403);
        $keranjang->delete();

        return back()->with('success', 'Buah dihapus dari keranjang.');
    }

    public function kosongkan()
    {
        auth()->user()->keranjang()->delete();

        return back()->with('success', 'Keranjang dikosongkan.');
    }
}
