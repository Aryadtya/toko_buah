<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlamatRequest;
use App\Models\Alamat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class AlamatController extends Controller
{
    public function index()
    {
        return view('alamat.index', ['alamat' => auth()->user()->alamat()->orderByDesc('is_utama')->latest()->paginate(10)]);
    }

    public function create()
    {
        return view('alamat.form', ['alamat' => new Alamat]);
    }

    public function store(AlamatRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        // Tanpa transaksi: di PostgreSQL lewat perantara koneksi (pooler), satu langkah gagal
        // membuat seluruh transaksi ditolak. Urutan ini tetap aman bila terhenti di tengah.
        $utama = ! empty($data['is_utama']) || ! $user->alamat()->exists();
        $baru = $user->alamat()->create(['is_utama' => $utama] + $data);
        if ($utama) {
            $user->alamat()->whereKeyNot($baru->id)->update(['is_utama' => false]);
        }

        // Kembali ke checkout yang tadi (keranjang atau "Beli sekarang").
        $tujuan = $request->session()->pull('checkout_kembali')
            ?? route($user->keranjang()->exists() ? 'checkout.create' : 'alamat.index');

        return redirect($tujuan)->with('success', 'Alamat disimpan.');
    }

    public function edit(Alamat $alamat)
    {
        Gate::authorize('update', $alamat);

        return view('alamat.form', compact('alamat'));
    }

    public function update(AlamatRequest $request, Alamat $alamat)
    {
        Gate::authorize('update', $alamat);
        $data = $request->validated();

        $utama = ! empty($data['is_utama']);
        $alamat->update(['is_utama' => $utama] + $data);
        if ($utama) {
            $alamat->user->alamat()->whereKeyNot($alamat->id)->update(['is_utama' => false]);
        }

        return redirect()->route('alamat.index')->with('success', 'Alamat diperbarui.');
    }

    public function utama(Alamat $alamat)
    {
        Gate::authorize('update', $alamat);

        // Satu perintah SQL: hanya alamat ini yang utama.
        $alamat->user->alamat()->update(['is_utama' => DB::raw('(id = '.(int) $alamat->id.')')]);

        return back()->with('success', 'Alamat utama diganti.');
    }

    public function destroy(Alamat $alamat)
    {
        Gate::authorize('delete', $alamat);
        $alamat->delete();

        return back()->with('success', 'Alamat dihapus.');
    }
}
