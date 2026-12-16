<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UbahUlasanRequest;
use App\Models\Ulasan;

class UlasanController extends Controller
{
    public function index()
    {
        return view('admin.ulasan.index', ['ulasan' => Ulasan::with('detail.pesanan.user')->latest()->latest('id')->paginate(15)]);
    }

    public function update(UbahUlasanRequest $request, Ulasan $ulasan)
    {
        $ulasan->update($request->validated());

        return back()->with('success', $ulasan->tampil ? 'Ulasan ditampilkan.' : 'Ulasan disembunyikan.');
    }
}
