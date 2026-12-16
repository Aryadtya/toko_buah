<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\AturanBisnis;
use App\Http\Controllers\Controller;
use App\Http\Requests\KategoriRequest;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        return view('admin.kategori.index', ['kategori' => Kategori::withCount('buah')->orderBy('nama')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => new Kategori]);
    }

    public function store(KategoriRequest $request)
    {
        Kategori::create($request->validated());

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function show(Kategori $kategori)
    {
        return redirect()->route('admin.kategori.edit', $kategori);
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(KategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Buah yang sudah dihapus (soft delete) masih merujuk ke kategorinya.
        if ($kategori->buah()->withTrashed()->exists()) {
            throw new AturanBisnis('Kategori tidak bisa dihapus karena masih dipakai oleh buah (termasuk riwayat buah yang sudah dihapus).');
        }
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
    }
}
