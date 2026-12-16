<?php

namespace Tests\Feature;

use App\Models\Buah;
use App\Models\Kategori;
use App\Models\Ulasan;
use App\Services\PesananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminKelolaTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_buah_dengan_foto_stok_dan_tampil(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $kategori = Kategori::factory()->create();
        $data = ['nama' => 'Salak Pondoh', 'kategori_id' => $kategori->id, 'harga' => 15000, 'satuan' => 'kg', 'stok' => 8, 'tampil' => '1'];
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->post('/admin/buah', $data + ['foto' => UploadedFile::fake()->createWithContent('a.png', $png)])->assertRedirect('/admin/buah');
        $buah = Buah::where('slug', 'salak-pondoh')->firstOrFail();
        Storage::disk('public')->assertExists($buah->foto);
        $lama = $buah->foto;

        $this->put("/admin/buah/{$buah->id}", ['harga' => 17000] + $data + ['foto' => UploadedFile::fake()->createWithContent('b.png', $png)])->assertRedirect();
        Storage::disk('public')->assertMissing($lama);
        $this->patch("/admin/buah/{$buah->id}/stok", ['stok' => 3])->assertSessionHas('success');
        $this->patch("/admin/buah/{$buah->id}/tampil")->assertSessionHas('success');
        $this->assertFalse($buah->fresh()->tampil);
        $this->assertSame(3, $buah->fresh()->stok);

        $this->delete("/admin/kategori/{$kategori->id}")->assertSessionHas('error');
        $foto = $buah->fresh()->foto;
        $this->delete("/admin/buah/{$buah->id}")->assertRedirect();
        $this->assertSoftDeleted('buah', ['id' => $buah->id]);
        Storage::disk('public')->assertMissing($foto);
    }

    public function test_semua_halaman_admin_terbuka(): void
    {
        $pesanan = $this->pesanan();
        $service = app(PesananService::class);
        $service->kirim($pesanan);
        $service->selesaikan($pesanan);
        $detail = $pesanan->detailPesanan()->first();
        $ulasan = Ulasan::create(['detail_id' => $detail->id, 'rating' => 4]);
        $komplain = $service->ajukanKomplain($pesanan, ['jenis' => 'lainnya', 'deskripsi' => 'Catatan untuk toko.']);
        $this->actingAs($this->admin());

        foreach ([
            '/admin', '/admin?periode=7', '/admin?periode=bulan', '/admin/buah', '/admin/buah/create', "/admin/buah/{$detail->buah_id}/edit",
            '/admin/kategori', '/admin/kategori/create', "/admin/kategori/{$detail->buah->kategori_id}/edit",
            '/admin/pesanan', '/admin/pesanan?status=dikomplain&metode=cod&q=TB&dari=2020-01-01', "/admin/pesanan/{$pesanan->kode}",
            '/admin/komplain', '/admin/komplain?status=baru', "/admin/komplain/{$komplain->id}", '/admin/ulasan', '/profile',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->patch("/admin/ulasan/{$ulasan->id}", ['tampil' => 0])->assertSessionHas('success');
        $this->assertFalse($ulasan->fresh()->tampil);
    }
}
