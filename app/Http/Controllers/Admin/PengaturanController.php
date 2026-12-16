<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InfoTokoRequest;
use App\Http\Requests\MetodePembayaranRequest;
use App\Models\MetodePembayaran;
use App\Models\Pengaturan;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('admin.pengaturan.index', [
            'rekening' => MetodePembayaran::orderBy('jenis')->orderBy('nama')->get(),
            'info' => Pengaturan::semua(),
        ]);
    }

    public function tambahRekening(MetodePembayaranRequest $request)
    {
        MetodePembayaran::create(['aktif' => $request->boolean('aktif')] + $request->validated());

        return back()->with('success', 'Metode pembayaran ditambahkan.');
    }

    public function ubahRekening(MetodePembayaranRequest $request, MetodePembayaran $metode)
    {
        $metode->update(['aktif' => $request->boolean('aktif')] + $request->validated());

        return back()->with('success', 'Metode pembayaran diperbarui.');
    }

    public function hapusRekening(MetodePembayaran $metode)
    {
        $metode->delete();

        return back()->with('success', 'Metode pembayaran dihapus.');
    }

    public function simpanInfo(InfoTokoRequest $request)
    {
        foreach ($request->validated() as $kunci => $nilai) {
            Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }

        return back()->with('success', 'Info toko disimpan.');
    }
}
