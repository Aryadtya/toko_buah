<?php

namespace Tests\Feature;

use App\Models\Buah;
use App\Models\Kategori;
use App\Models\Ulasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_melihat_katalog_tanpa_buah_tersembunyi(): void
    {
        Buah::factory()->create(['nama' => 'Mangga Harum', 'slug' => 'mangga-harum']);
        $sembunyi = Buah::factory()->create(['nama' => 'Durian Rahasia', 'slug' => 'durian-rahasia', 'tampil' => false]);

        $this->get('/')->assertOk()->assertSee('Mangga Harum')->assertDontSee('Durian Rahasia');
        $this->get('/buah/'.$sembunyi->slug)->assertNotFound();
        $this->get('/buah/mangga-harum')->assertOk()->assertSee('Stok tersisa');
    }

    public function test_pencarian_dan_filter_kategori(): void
    {
        $impor = Kategori::factory()->create(['nama' => 'Buah Impor']);
        Buah::factory()->create(['nama' => 'Apel Fuji', 'slug' => 'apel-fuji', 'kategori_id' => $impor->id]);
        Buah::factory()->create(['nama' => 'Pisang Raja', 'slug' => 'pisang-raja']);

        $this->get('/buah?q=apel')->assertSee('Apel Fuji')->assertDontSee('Pisang Raja');
        $this->get('/buah?kategori=buah-impor')->assertSee('Apel Fuji')->assertDontSee('Pisang Raja');
        $this->get('/buah?kategori='.$impor->id)->assertSee('Apel Fuji')->assertDontSee('Pisang Raja');
        $this->get('/buah?urut=termurah')->assertOk();
    }

    public function test_rata_rata_bintang_hanya_menghitung_ulasan_tampil(): void
    {
        $buah = Buah::factory()->create(['stok' => 50]);
        foreach ([[5, true], [4, true], [1, false]] as [$rating, $tampil]) {
            $detail = $this->pesanan(buah: $buah, jumlah: 1)->detailPesanan->first();
            Ulasan::create(['detail_id' => $detail->id, 'rating' => $rating, 'tampil' => $tampil]);
        }

        $hasil = Buah::denganRating()->findOrFail($buah->id);
        $this->assertSame(4.5, (float) $hasil->ulasan_avg_rating);
        $this->assertSame(2, $hasil->ulasan_count);
        $this->get('/buah/'.$buah->slug)->assertSee('4,5 (2)');
    }
}
