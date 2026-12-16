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

        DB::transaction(function () use ($data, $user) {
            // Alamat pertama otomatis menjadi utama.
            $utama = ! empty($data['is_utama']) || ! $user->alamat()->exists();
            if ($utama) {
                $user->alamat()->update(['is_utama' => false]);
            }
            $user->alamat()->create(['is_utama' => $utama] + $data);
        });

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

        DB::transaction(function () use ($data, $alamat) {
            $utama = ! empty($data['is_utama']);
            if ($utama) {
                $alamat->user->alamat()->whereKeyNot($alamat->id)->update(['is_utama' => false]);
            }
            $alamat->update(['is_utama' => $utama] + $data);
        });

        return redirect()->route('alamat.index')->with('success', 'Alamat diperbarui.');
    }

    public function utama(Alamat $alamat)
    {
        Gate::authorize('update', $alamat);

        DB::transaction(function () use ($alamat) {
            $alamat->user->alamat()->update(['is_utama' => false]);
            $alamat->update(['is_utama' => true]);
        });

        return back()->with('success', 'Alamat utama diganti.');
    }

    public function destroy(Alamat $alamat)
    {
        Gate::authorize('delete', $alamat);
        $alamat->delete();

        return back()->with('success', 'Alamat dihapus.');
    }
}
