<?php

namespace App\Http\Controllers;

use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use App\Models\Pesanan;
use App\Services\Payment\PaymentGateway;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = StatusPesanan::tryFrom($request->string('status')->value());

        return view('pesanan.index', [
            'status' => $status,
            'pesanan' => $request->user()->pesanan()->with('pembayaran', 'detailPesanan')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->latest('id')->paginate(10)->withQueryString(),
        ]);
    }

    public function show(Pesanan $pesanan, PesananService $service)
    {
        Gate::authorize('view', $pesanan);
        $service->batalkanBilaKedaluwarsa($pesanan);

        if ($pesanan->notif_kirim) {
            $pesanan->update(['notif_kirim' => false]);
        }

        return view('pesanan.show', [
            'pesanan' => $pesanan->load('detailPesanan.ulasan', 'detailPesanan.buah', 'pengiriman', 'pembayaran', 'komplain'),
        ]);
    }

    public function bayar(Pesanan $pesanan, PaymentGateway $gateway)
    {
        Gate::authorize('update', $pesanan);

        $token = DB::transaction(function () use ($pesanan, $gateway) {
            $pesanan = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            $bayar = $pesanan->pembayaran;

            if ($pesanan->status !== StatusPesanan::MENUNGGU_PEMBAYARAN || $bayar->metode !== MetodeBayar::ONLINE || $bayar->manual()) {
                throw new AturanBisnis('Pesanan ini tidak menunggu pembayaran online.');
            }
            if ($pesanan->batas_bayar?->isPast()) {
                throw new AturanBisnis('Batas waktu pembayaran sudah lewat.');
            }
            if (! $bayar->snap_token) {
                $bayar->update(['snap_token' => $gateway->buatTransaksi($pesanan)]);
            }

            return $bayar->snap_token;
        });

        return response()->json(['snap_token' => $token]);
    }

    /** Pelanggan menyatakan sudah transfer / memindai QR; admin yang mengonfirmasi. */
    public function lapor(Pesanan $pesanan, PesananService $service)
    {
        Gate::authorize('update', $pesanan);
        $service->laporkanBayar($pesanan);

        return back()->with('success', 'Terima kasih. Pembayaran Anda akan dicek oleh admin.');
    }

    public function notifikasi(Request $request)
    {
        return response()->json(['jumlah' => $request->user()->pesanan()->where('notif_kirim', true)->count()]);
    }

    public function batal(Pesanan $pesanan, PesananService $service)
    {
        Gate::authorize('update', $pesanan);

        DB::transaction(function () use ($pesanan, $service) {
            // Pelanggan hanya boleh membatalkan pesanan yang belum dibayar.
            $terbaru = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            if ($terbaru->status !== StatusPesanan::MENUNGGU_PEMBAYARAN || $terbaru->pembayaran->dilaporkan_pada) {
                throw new AturanBisnis('Pesanan ini sudah tidak bisa dibatalkan.');
            }
            $service->batalkan($pesanan);
        });

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function selesai(Pesanan $pesanan, PesananService $service)
    {
        Gate::authorize('update', $pesanan);
        $service->selesaikan($pesanan);

        return back()->with('success', 'Terima kasih! Pesanan ditandai sudah diterima.');
    }
}
