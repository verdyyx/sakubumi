<?php

namespace Tests\Feature;

use App\Models\Dompet;
use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutentikasiPeranTest extends TestCase
{
    use RefreshDatabase;

    public function test_nasabah_dapat_mendaftar_dan_otomatis_mendapat_dompet(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Warga Baru',
            'email' => 'warga@sakubumi.id',
            'no_hp' => '081299998888',
            'alamat' => 'Jl. Hijau No. 1',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('nasabah.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'warga@sakubumi.id')->firstOrFail();
        $this->assertSame(User::ROLE_NASABAH, $user->role);

        $nasabah = Nasabah::where('user_id', $user->id)->first();
        $this->assertNotNull($nasabah);

        $dompet = Dompet::where('nasabah_id', $nasabah->id)->first();
        $this->assertNotNull($dompet);
        $this->assertSame(0, $dompet->saldo);
    }

    public function test_akun_tidak_bisa_masuk_lewat_halaman_peran_lain(): void
    {
        User::factory()->create([
            'email' => 'petugas@sakubumi.id',
            'password' => 'sakubumi123',
            'role' => User::ROLE_PETUGAS,
            'is_active' => true,
        ]);

        $response = $this->post('/masuk/admin', [
            'email' => 'petugas@sakubumi.id',
            'password' => 'sakubumi123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        User::factory()->create([
            'email' => 'nonaktif@sakubumi.id',
            'password' => 'sakubumi123',
            'role' => User::ROLE_NASABAH,
            'is_active' => false,
        ]);

        $response = $this->post('/masuk/nasabah', [
            'email' => 'nonaktif@sakubumi.id',
            'password' => 'sakubumi123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_middleware_role_memblokir_akses_lintas_peran(): void
    {
        $nasabahUser = User::factory()->create([
            'role' => User::ROLE_NASABAH,
            'is_active' => true,
        ]);

        Nasabah::create([
            'user_id' => $nasabahUser->id,
            'kode_nasabah' => 'NSB-9001',
        ]);

        $this->actingAs($nasabahUser)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($nasabahUser)
            ->get('/petugas/dashboard')
            ->assertForbidden();
    }

    public function test_seeder_demo_konsisten_dan_beranda_serta_login_berfungsi(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 8);
        $this->assertDatabaseCount('nasabah', 5);
        $this->assertDatabaseCount('dompet', 5);
        $this->assertDatabaseCount('kategori_sampah', 5);
        $this->assertDatabaseCount('artikel_edukasi', 6);

        $this->get('/')->assertOk()->assertSee('SAKUBUMI');
        $this->get('/pilih-peran')->assertOk();

        $this->post('/masuk/admin', [
            'email' => 'admin@sakubumi.id',
            'password' => 'sakubumi123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/dashboard')->assertOk()->assertSee('Total Sampah Terkumpul');
    }

    public function test_percobaan_login_gagal_berulang_dibatasi_throttle(): void
    {
        User::factory()->create([
            'email' => 'nasabah@sakubumi.id',
            'password' => 'sakubumi123',
            'role' => User::ROLE_NASABAH,
            'is_active' => true,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk/nasabah', [
                'email' => 'nasabah@sakubumi.id',
                'password' => 'salah-terus',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/masuk/nasabah', [
            'email' => 'nasabah@sakubumi.id',
            'password' => 'sakubumi123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
