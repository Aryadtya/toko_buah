<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Http\Requests\KomplainRequest;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class KomplainController extends Controller
{
    public function create(Pesanan $pesanan)
    {
        Gate::authorize('view', $pesanan);

        if (! in_array($pesanan->status, [StatusPesanan::DIKIRIM, StatusPesanan::SELESAI], true) || $pesanan->adaKomplainTerbuka()) {
            return redirect()->route('pesanan.show', $pesanan->kode)->with('error', 'Komplain tidak bisa diajukan untuk pesanan ini.');
        }

        return view('komplain.create', compact('pesanan'));
    }

    public function store(KomplainRequest $request, Pesanan $pesanan, PesananService $service)
    {
        $data = $request->safe()->except('foto_bukti');
        $path = $request->file('foto_bukti')?->store('komplain', 'public');

        try {
            $service->ajukanKomplain($pesanan, $data + ['foto_bukti' => $path]);
        } catch (Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        return redirect()->route('pesanan.show', $pesanan->kode)->with('success', 'Komplain terkirim. Admin akan segera menanggapi.');
    }
}
