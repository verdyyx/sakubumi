<?php

namespace Tests\Feature;

use App\Models\DetailSetoran;
use App\Models\HargaSampah;
use App\Models\KategoriSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;
use Tests\TestCase;

class KatalogHargaTest extends TestCase
{
    use RefreshDatabase;

    public function test_publik_dapat_melihat_katalog_aktif_dan_mencari_kategori(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $plastik = KategoriSampah::create([
            'nama' => 'Plastik PET',
            'slug' => 'plastik-pet',
            'deskripsi' => 'Botol plastik bersih',
            'is_aktif' => true,
        ]);

        HargaSampah::create([
            'kategori_sampah_id' => $plastik->id,
            'harga_per_kg' => 3500,
            'berlaku_mulai' => now()->subDay(),
            'dibuat_oleh' => $admin->id,
        ]);

        $nonaktif = KategoriSampah::create([
            'nama' => 'Elektronik Rusak',
            'slug' => 'elektronik-rusak',
            'is_aktif' => false,
        ]);

        HargaSampah::create([
            'kategori_sampah_id' => $nonaktif->id,
            'harga_per_kg' => 5000,
            'berlaku_mulai' => now()->subDay(),
            'dibuat_oleh' => $admin->id,
        ]);

        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Plastik PET')
            ->assertSee('Rp3.500/kg')
            ->assertDontSee('Elektronik Rusak');

        $this->get('/katalog?cari=Plastik')
            ->assertOk()
            ->assertSee('Plastik PET');
    }

    public function test_admin_dapat_menambah_kategori_dengan_gambar_diperkecil_dan_harga_awal(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $gambarBesar = UploadedFile::fake()->image('plastik.jpg', 2000, 1500);

        $response = $this->actingAs($admin)->post('/admin/kategori', [
            'nama' => 'Plastik HDPE',
            'deskripsi' => 'Jerigen dan tutup botol bersih.',
            'harga_per_kg' => 4200,
            'is_aktif' => '1',
            'gambar' => $gambarBesar,
        ]);

        $kategori = KategoriSampah::where('slug', 'plastik-hdpe')->firstOrFail();
        $response->assertRedirect(route('admin.kategori.show', $kategori));

        $this->assertNotNull($kategori->gambar);
        Storage::disk('public')->assertExists($kategori->gambar);

        $dimensi = Image::make(Storage::disk('public')->get($kategori->gambar));
        $this->assertLessThanOrEqual(1200, $dimensi->width());
        $this->assertLessThanOrEqual(1200, $dimensi->height());

        $this->assertDatabaseHas('harga_sampah', [
            'kategori_sampah_id' => $kategori->id,
            'harga_per_kg' => 4200,
            'dibuat_oleh' => $admin->id,
        ]);
    }

    public function test_ubah_harga_membuat_riwayat_baru_dan_tidak_mengubah_detail_transaksi_lama(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $nasabahUser = User::factory()->create(['role' => User::ROLE_NASABAH]);
        $nasabah = Nasabah::create([
            'user_id' => $nasabahUser->id,
            'kode_nasabah' => 'NSB-7001',
        ]);

        $kategori = KategoriSampah::create([
            'nama' => 'Logam Aluminium',
            'slug' => 'logam-aluminium',
            'is_aktif' => true,
        ]);

        HargaSampah::create([
            'kategori_sampah_id' => $kategori->id,
            'harga_per_kg' => 8000,
            'berlaku_mulai' => now()->subDays(5),
            'dibuat_oleh' => $admin->id,
        ]);

        $setoran = Setoran::create([
            'kode_setoran' => 'STR-TEST-001',
            'nasabah_id' => $nasabah->id,
            'status' => Setoran::STATUS_SELESAI,
            'diajukan_pada' => now()->subDays(2),
            'total_nilai' => 16000,
        ]);

        $detail = DetailSetoran::create([
            'setoran_id' => $setoran->id,
            'kategori_sampah_id' => $kategori->id,
            'berat_perkiraan' => 2.00,
            'berat_aktual' => 2.00,
            'harga_per_kg' => 8000,
            'subtotal' => 16000,
        ]);

        $this->actingAs($admin)->post(route('admin.kategori.harga.store', $kategori), [
            'harga_per_kg' => 9500,
        ])->assertRedirect(route('admin.kategori.show', $kategori));

        $this->assertSame(2, $kategori->hargaSampah()->count());
        $this->assertSame(9500, $kategori->fresh('hargaAktif')->hargaAktif->harga_per_kg);
        $this->assertSame(8000, $detail->fresh()->harga_per_kg);
        $this->assertDatabaseHas('log_aktivitas', [
            'aksi' => 'ubah_harga',
            'user_id' => $admin->id,
            'target_id' => $kategori->id,
        ]);
    }

    public function test_non_admin_tidak_dapat_mengakses_kelola_kategori(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);

        $this->actingAs($petugas)
            ->get('/admin/kategori')
            ->assertForbidden();
    }

    public function test_kategori_yang_sudah_dipakai_transaksi_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $nasabahUser = User::factory()->create(['role' => User::ROLE_NASABAH]);
        $nasabah = Nasabah::create([
            'user_id' => $nasabahUser->id,
            'kode_nasabah' => 'NSB-7002',
        ]);

        $kategori = KategoriSampah::create([
            'nama' => 'Kardus',
            'slug' => 'kardus',
            'is_aktif' => true,
        ]);

        $setoran = Setoran::create([
            'kode_setoran' => 'STR-TEST-002',
            'nasabah_id' => $nasabah->id,
            'status' => Setoran::STATUS_DIAJUKAN,
            'diajukan_pada' => now(),
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran->id,
            'kategori_sampah_id' => $kategori->id,
            'berat_perkiraan' => 3.00,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.kategori.destroy', $kategori))
            ->assertRedirect(route('admin.kategori.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori_sampah', ['id' => $kategori->id]);
    }
}
