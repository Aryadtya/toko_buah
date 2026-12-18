<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = User::where('role', 'customer')
            ->withCount('pesanan')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%'.$request->string('q').'%')
                ->orWhere('email', 'like', '%'.$request->string('q').'%')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    /** Hanya akun pelanggan yang belum pernah belanja; riwayat pesanan dipakai laporan penjualan. */
    public function destroy(User $pelanggan)
    {
        abort_if($pelanggan->isAdmin(), 403);

        if ($pelanggan->pesanan()->exists()) {
            return back()->with('error', 'Akun ini punya riwayat pesanan, jadi tidak bisa dihapus.');
        }

        $pelanggan->delete(); // alamat dan keranjang ikut terhapus.

        return back()->with('success', 'Akun pelanggan dihapus.');
    }
}
