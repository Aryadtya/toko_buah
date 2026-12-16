<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\Payment\PaymentGateway;
use App\Services\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentGateway $gateway, PembayaranService $service)
    {
        $data = $request->all();

        if (! $gateway->verifikasiNotifikasi($data)) {
            Log::warning('Notifikasi Midtrans dengan signature tidak valid ditolak.');

            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $pesanan = Pesanan::where('kode', $data['order_id'])->first();
        if (! $pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ((int) round((float) $data['gross_amount']) !== $pesanan->total) {
            Log::warning('Jumlah pada notifikasi Midtrans tidak cocok; diabaikan.', ['kode' => $pesanan->kode]);

            return response()->json(['message' => 'Diabaikan.']);
        }

        $service->prosesNotifikasi($pesanan, $data);

        return response()->json(['message' => 'OK']);
    }
}
