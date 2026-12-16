<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Exceptions\AturanBisnis;
use App\Http\Requests\UlasanRequest;
use App\Models\DetailPesanan;
use Illuminate\Database\UniqueConstraintViolationException;

class UlasanController extends Controller
{
    public function store(UlasanRequest $request, DetailPesanan $detail)
    {
        if ($detail->pesanan->status !== StatusPesanan::SELESAI) {
            throw new AturanBisnis('Ulasan hanya bisa ditulis setelah pesanan selesai.');
        }

        try {
            if ($detail->ulasan()->exists()) {
                throw new AturanBisnis('Buah ini sudah diulas.');
            }
            $detail->ulasan()->create($request->validated() + ['tampil' => true]);
        } catch (UniqueConstraintViolationException) {
            throw new AturanBisnis('Buah ini sudah diulas.');
        }

        return back()->with('success', 'Ulasan terkirim. Terima kasih!');
    }
}
