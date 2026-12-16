<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profil_dan_alamat_bisa_dikelola(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/profile')->assertOk()->assertDontSee('Hapus akun');
        $this->patch('/profile', ['name' => 'Budi', 'email' => 'budi@example.com', 'no_hp' => '0812345'])->assertSessionHasNoErrors();
        $this->assertSame('0812345', $user->fresh()->no_hp);

        $data = ['penerima' => 'Budi', 'no_hp' => '0812', 'alamat_lengkap' => 'Jl. Melati 1', 'kota' => 'Gorontalo'];
        $this->get('/alamat/create')->assertOk();
        $this->post('/alamat', $data);
        $this->post('/alamat', ['penerima' => 'Ani', 'is_utama' => '1'] + $data);
        $this->assertSame(1, $user->alamat()->where('is_utama', true)->count());
        $pertama = $user->alamat()->where('penerima', 'Budi')->first();
        $this->patch("/alamat/{$pertama->id}/utama");
        $this->assertTrue($pertama->fresh()->is_utama);
        $this->get('/alamat')->assertOk()->assertSee('Jl. Melati 1');
        $this->get("/alamat/{$pertama->id}/edit")->assertOk();
        $this->put("/alamat/{$pertama->id}", ['kota' => 'Limboto'] + $data);
        $this->assertSame('Limboto', $pertama->fresh()->kota);
        $this->delete("/alamat/{$pertama->id}");
        $this->assertSoftDeleted('alamat', ['id' => $pertama->id]);
    }

    public function test_ganti_sandi_menolak_sandi_lama_yang_salah(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put('/password', ['current_password' => 'salah', 'password' => 'sandi-baru-123', 'password_confirmation' => 'sandi-baru-123'])
            ->assertSessionHasErrorsIn('updatePassword', 'current_password');
        $this->put('/password', ['current_password' => 'password', 'password' => 'sandi-baru-123', 'password_confirmation' => 'sandi-baru-123'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('sandi-baru-123', $user->fresh()->password));
    }

    public function test_lupa_sandi_tidak_membocorkan_email(): void
    {
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();
        $pesan = session('status');
        $this->post('/forgot-password', ['email' => 'tidak-ada@example.com'])->assertSessionHasNoErrors()->assertSessionHas('status', $pesan);
    }
}
