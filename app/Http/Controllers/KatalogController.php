<?php

namespace App\Http\Controllers;

use App\Models\Buah;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KatalogController extends Controller
{
    public const URUT = ['terbaru' => 'Terbaru', 'termurah' => 'Harga termurah', 'termahal' => 'Harga termahal'];

    public function index(Request $request)
    {
        $q = trim($request->string('q'));
        $urut = $request->string('urut')->value();
        $semua = Kategori::orderBy('nama')->get();

        // Filter kategori menerima slug maupun ID.
        $filter = $request->string('kategori')->value();
        $kategori = $semua->first(fn ($k) => (string) $k->id === $filter || Str::slug($k->nama) === $filter);

        $buah = Buah::query()->where('tampil', true)->with('kategori')->denganRating()
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', '%'.addcslashes($q, '%_\\').'%'))
            ->when($filter !== '', fn ($query) => $query->where('kategori_id', $kategori?->id ?? 0));

        match ($urut) {
            'termurah' => $buah->orderBy('harga'),
            'termahal' => $buah->orderByDesc('harga'),
            default => $buah->latest()->orderByDesc('id'),
        };

        return view('katalog.index', [
            'buah' => $buah->paginate(12)->withQueryString(),
            'semuaKategori' => $semua,
            'kategoriAktif' => $kategori,
            'q' => $q,
            'urut' => array_key_exists($urut, self::URUT) ? $urut : 'terbaru',
        ]);
    }

    public function show(Buah $buah)
    {
        abort_unless($buah->tampil, 404);

        $buah = Buah::with('kategori')->denganRating()->findOrFail($buah->id);

        return view('katalog.show', [
            'buah' => $buah,
            'ulasan' => $buah->ulasan()->where('ulasan.tampil', true)->with('detail.pesanan.user')->latest('ulasan.created_at')->paginate(10),
        ]);
    }
}
