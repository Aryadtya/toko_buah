<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusKomplain;
use App\Http\Controllers\Controller;
use App\Http\Requests\TanggapanKomplainRequest;
use App\Models\Komplain;
use App\Services\PesananService;
use Illuminate\Http\Request;

class KomplainController extends Controller
{
    public function index(Request $request)
    {
        $status = StatusKomplain::tryFrom($request->string('status')->value());

        return view('admin.komplain.index', [
            'status' => $status,
            'komplain' => Komplain::with('pesanan.user')->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function show(Komplain $komplain)
    {
        return view('admin.komplain.show', ['komplain' => $komplain->load('pesanan.user', 'pesanan.detailPesanan')]);
    }

    public function update(TanggapanKomplainRequest $request, Komplain $komplain, PesananService $service)
    {
        $service->tanggapiKomplain($komplain, StatusKomplain::from($request->validated('status')), $request->validated('tanggapan'));

        return back()->with('success', 'Komplain diperbarui.');
    }
}
