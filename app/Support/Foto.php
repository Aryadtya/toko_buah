<?php

namespace App\Support;

use App\Models\Berkas;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Penyimpanan foto (produk dan bukti komplain).
 *
 * - FOTO_DISK=public   : disimpan di storage/app/public (lokal, Laragon, hosting biasa).
 * - FOTO_DISK=database : disimpan di tabel `berkas` (Vercel, karena filesystem server tidak permanen).
 */
class Foto
{
    public static function menggunakanDatabase(): bool
    {
        return config('toko.disk_foto') === 'database';
    }

    /** Simpan file dan kembalikan path relatif yang dicatat di kolom foto. */
    public static function simpan(UploadedFile $file, string $folder): string
    {
        if (! self::menggunakanDatabase()) {
            return $file->store($folder, 'public');
        }

        $path = $folder.'/'.Str::random(40).'.'.($file->extension() ?: 'jpg');
        Berkas::create([
            'path' => $path,
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'ukuran' => (int) $file->getSize(),
            'isi' => base64_encode($file->get()),
        ]);

        return $path;
    }

    public static function hapus(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (self::menggunakanDatabase()) {
            Berkas::where('path', $path)->delete();
        } else {
            Storage::disk('public')->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return self::menggunakanDatabase() ? route('foto.tampil', ['path' => $path]) : asset('storage/'.$path);
    }
}
