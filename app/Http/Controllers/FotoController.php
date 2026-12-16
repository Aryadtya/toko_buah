<?php

namespace App\Http\Controllers;

use App\Models\Berkas;

/** Menampilkan foto yang disimpan di database. */
class FotoController extends Controller
{
    public function __invoke(string $path)
    {
        $berkas = Berkas::where('path', $path)->firstOrFail();
        $mime = str_starts_with($berkas->mime, 'image/') ? $berkas->mime : 'application/octet-stream';

        return response(base64_decode($berkas->isi), 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
