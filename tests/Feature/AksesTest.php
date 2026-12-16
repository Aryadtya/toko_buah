<?php

namespace Tests\Feature;

use App\Models\Alamat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $this->get('/keranjang')->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_hanya_admin_yang_bisa_membuka_panel_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin')->assertOk();
        $this->actingAs($this->admin())->get('/keranjang')->assertRedirect('/admin');
    }

    public function test_pelanggan_tidak_bisa_mengakses_data_pelanggan_lain(): void
    {
        $pesanan = $this->pesanan();
        $alamat = Alamat::factory()->create();
        $lain = User::factory()->create();

        $this->actingAs($lain)->get('/pesanan/'.$pesanan->kode)->assertForbidden();
        $this->actingAs($lain)->post('/pesanan/'.$pesanan->kode.'/batal')->assertForbidden();
        $this->actingAs($lain)->get("/alamat/{$alamat->id}/edit")->assertForbidden();
        $this->actingAs($lain)->delete("/alamat/{$alamat->id}")->assertForbidden();
        $this->actingAs($lain)->post("/detail-pesanan/{$pesanan->detailPesanan->first()->id}/ulasan", ['rating' => 5])->assertForbidden();
    }

    public function test_peran_tidak_bisa_diubah_lewat_form_profil(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->patch('/profile', ['name' => 'X', 'email' => $user->email, 'role' => 'admin']);
        $this->assertSame('customer', $user->fresh()->role);
    }
}
