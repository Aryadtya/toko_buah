<?php

namespace App\Http\Controllers;

use App\Models\Buah;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $buah = Buah::query()->where('tampil', true)->with('kategori')->withAvg(['ulasan' => fn ($q) => $q->where('tampil', true)], 'rating')->withCount(['ulasan' => fn ($q) => $q->where('tampil', true)]);
        if ($request->filled('q')) {
            $buah->where('nama', 'like', '%'.$request->string('q').'%');
        } if ($request->filled('kategori')) {
            $buah->where('kategori_id', $request->integer('kategori'));
        } match ($request->get('urut')) {
            'harga termurah' => $buah->orderBy('harga'),'harga termahal' => $buah->orderByDesc('harga'),default => $buah->latest()
        };

        return view('katalog.index', ['buah' => $buah->paginate(12)->withQueryString(), 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function show(Buah $buah)
    {
        abort_unless($buah->tampil, true);

        return view('katalog.show', ['buah' => $buah->load('kategori')->loadAvg(['ulasan' => fn ($q) => $q->where('tampil', true)], 'rating')->loadCount(['ulasan' => fn ($q) => $q->where('tampil', true)]), 'ulasan' => $buah->ulasan()->where('tampil', true)->with('detail.pesanan.user')->latest()->paginate(10)]);
    }
}
