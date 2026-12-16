<?php

namespace Tests\Feature;

use App\Enums\StatusPesanan;
use App\Models\Berkas;
use App\Models\Buah;
use App\Models\Kategori;
use App\Support\Pencarian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Perilaku khusus saat berjalan di Vercel: foto di database dan tugas berkala lewat permintaan. */
class DeployVercelTest extends TestCase
{
    use RefreshDatabase;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    public function test_foto_disimpan_ditampilkan_dan_dihapus_dari_database(): void
    {
        config(['toko.disk_foto' => 'database']);
        $this->actingAs($this->admin());
        $kategori = Kategori::factory()->create();
        $data = ['nama' => 'Salak Pondoh', 'kategori_id' => $kategori->id, 'harga' => 15000, 'satuan' => 'kg', 'stok' => 8, 'tampil' => '1'];

        $this->post('/admin/buah', $data + ['foto' => UploadedFile::fake()->createWithContent('a.png', base64_decode(self::PNG))])->assertRedirect('/admin/buah');
        $buah = Buah::where('slug', 'salak-pondoh')->firstOrFail();
        $this->assertDatabaseHas('berkas', ['path' => $buah->foto]);
        $this->assertSame(route('foto.tampil', ['path' => $buah->foto]), $buah->fotoUrl());

        $respons = $this->get($buah->fotoUrl());
        $respons->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame(base64_decode(self::PNG), $respons->getContent());

        $foto = $buah->foto;
        $this->delete("/admin/buah/{$buah->id}")->assertRedirect();
        $this->assertDatabaseMissing('berkas', ['path' => $foto]);
        $this->get(route('foto.tampil', ['path' => $foto]))->assertNotFound();
    }

    public function test_berkas_selain_gambar_dikirim_sebagai_biner(): void
    {
        $berkas = Berkas::create(['path' => 'buah/x.html', 'mime' => 'text/html', 'ukuran' => 3, 'isi' => base64_encode('<b>')]);

        $this->get(route('foto.tampil', ['path' => $berkas->path]))->assertOk()->assertHeader('Content-Type', 'application/octet-stream');
    }

    public function test_tugas_berkala_berjalan_saat_ada_pengunjung_dan_dibatasi_cache(): void
    {
        config(['toko.tugas_via_permintaan' => true]);
        Cache::flush();
        $pesanan = $this->pesanan('online');
        $pesanan->update(['batas_bayar' => now()->subMinute()]);
        $this->assertSame(StatusPesanan::MENUNGGU_PEMBAYARAN, $pesanan->fresh()->status);

        $this->get('/')->assertOk();
        $this->assertSame(StatusPesanan::DIBATALKAN, $pesanan->fresh()->status);

        // Dalam satu menit tugas tidak diulang.
        $this->assertFalse(Cache::add('tugas:pesanan-kedaluwarsa', 1, 60));
    }

    public function test_tugas_berkala_mati_secara_bawaan(): void
    {
        $pesanan = $this->pesanan('online');
        $pesanan->update(['batas_bayar' => now()->subMinute()]);

        $this->get('/')->assertOk();
        $this->assertSame(StatusPesanan::MENUNGGU_PEMBAYARAN, $pesanan->fresh()->status);
    }

    public function test_pencarian_memakai_operator_sesuai_database(): void
    {
        Buah::factory()->create(['nama' => 'Pisang Ambon']);

        $diharapkan = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $this->assertSame($diharapkan, Pencarian::like());
        // Huruf kecil tetap menemukan "Pisang" (Postgres membedakan huruf besar/kecil bila memakai LIKE).
        $this->get('/buah?q=pisang')->assertOk()->assertSee('Pisang Ambon');
    }
}
