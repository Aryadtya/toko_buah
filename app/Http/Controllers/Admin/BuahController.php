<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuahRequest;
use App\Http\Requests\StokRequest;
use App\Models\Buah;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BuahController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->string('q'));

        return view('admin.buah.index', [
            'buah' => Buah::with('kategori')
                ->when($q !== '', fn ($query) => $query->where('nama', 'like', '%'.addcslashes($q, '%_\\').'%'))
                ->when($request->integer('kategori'), fn ($query, $id) => $query->where('kategori_id', $id))
                ->latest()->latest('id')->paginate(15)->withQueryString(),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.buah.form', ['buah' => new Buah(['tampil' => true, 'satuan' => 'kg', 'stok' => 0]), 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function store(BuahRequest $request)
    {
        $data = $request->safe()->except('foto');
        $data['tampil'] = $request->boolean('tampil');
        $data['slug'] = Buah::buatSlug($data['nama']);
        $data['foto'] = $request->file('foto')?->store('buah', 'public');
        Buah::create($data);

        return redirect()->route('admin.buah.index')->with('success', 'Buah ditambahkan.');
    }

    public function show(Buah $buah)
    {
        return redirect()->route('admin.buah.edit', $buah);
    }

    public function edit(Buah $buah)
    {
        return view('admin.buah.form', ['buah' => $buah, 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function update(BuahRequest $request, Buah $buah)
    {
        $data = $request->safe()->except('foto');
        $data['tampil'] = $request->boolean('tampil');
        if ($data['nama'] !== $buah->nama) {
            $data['slug'] = Buah::buatSlug($data['nama'], $buah->id);
        }

        // Stok hanya ditulis bila admin memang mengubahnya.
        if ($request->filled('stok_awal') && (int) $data['stok'] === $request->integer('stok_awal')) {
            unset($data['stok']);
        }

        $lama = null;
        if ($request->hasFile('foto')) {
            $lama = $buah->foto;
            $data['foto'] = $request->file('foto')->store('buah', 'public');
        }
        $buah->update($data);
        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()->route('admin.buah.index')->with('success', 'Buah diperbarui.');
    }

    public function destroy(Buah $buah)
    {
        $foto = $buah->foto;
        DB::transaction(function () use ($buah) {
            $buah->keranjang()->delete();
            $buah->update(['foto' => null]);
            $buah->delete();
        });
        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.buah.index')->with('success', 'Buah dihapus.');
    }

    public function stok(StokRequest $request, Buah $buah)
    {
        $buah->update($request->validated());

        return back()->with('success', "Stok {$buah->nama} diperbarui.");
    }

    public function tampil(Buah $buah)
    {
        $buah->update(['tampil' => ! $buah->tampil]);

        return back()->with('success', $buah->nama.($buah->tampil ? ' ditampilkan di web.' : ' disembunyikan dari web.'));
    }
}
