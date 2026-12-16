<?php

namespace App\Services\Payment;

use App\Models\Pesanan;

interface PaymentGateway
{
    /** Mengembalikan token pembayaran. */
    public function buatTransaksi(Pesanan $pesanan): string;

    public function verifikasiNotifikasi(array $payload): bool;
}
