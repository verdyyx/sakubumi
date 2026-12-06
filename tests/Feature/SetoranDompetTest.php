<?php

namespace Tests\Feature;

use App\Models\DetailSetoran;
use App\Models\Dompet;
use App\Models\HargaSampah;
use App\Models\KategoriSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use App\Models\TransaksiSaldo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SetoranDompetTest extends TestCase
{
    use RefreshDatabase;

    private function buatDataDasar(): array
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);

        $nasabahUser = User::factory()->create(['role' => User::ROLE_NASABAH]);
        $nasabah = Nasabah::create([
            'user_id' => $nasabahUser->id,
            'kode_nasabah' => 'NSB-8001',
        ]);
        $dompet = Dompet::create([
            'nasabah_id' => $nasabah->id,
            'saldo' => 0,
        ]);

        $plastik = KategoriSampah::create([
            'nama' => 'Plastik',
            'slug' => 'plastik',
            'is_aktif' => true,
        ]);
        HargaSampah::create([
            'kategori_sampah_id' => $plastik->id,
            'harga_per_kg' => 3000,
            'berlaku_mulai' => now()->subDay(),
            'dibuat_oleh' => $admin->id,
        ]);

        $kardus = KategoriSampah::create([
            'nama' => 'Kardus',
            'slug' => 'kardus',
            'is_aktif' => true,
        ]);
        HargaSampah::create([
            'kategori_sampah_id' => $kardus->id,
            'harga_per_kg' => 2000,
            'berlaku_mulai' => now()->subDay(),
            'dibuat_oleh' => $admin->id,
        ]);

        return compact('admin', 'petugas', 'nasabahUser', 'nasabah', 'dompet', 'plastik', 'kardus');
    }

    public function test_alur_lengkap_setoran_sampai_saldo_bertambah_dan_validasi_ganda_aman(): void
    {
        $data = $this->buatDataDasar();

        // 1. Nasabah mengajukan setoran multi-baris
        $response = $this->actingAs($data['nasabahUser'])->post('/nasabah/setoran', [
            'catatan_nasabah' => 'Sudah dicuci bersih',
            'items' => [
                ['kategori_sampah_id' => $data['plastik']->id, 'berat_perkiraan' => 4.5],
                ['kategori_sampah_id' => $data['kardus']->id, 'berat_perkiraan' => 3.0],
            ],
        ]);

        $setoran = Setoran::firstOrFail();
        $response->assertRedirect(route('nasabah.setoran.show', $setoran));
        $this->assertSame(Setoran::STATUS_DIAJUKAN, $setoran->status);
        $this->assertCount(2, $setoran->detailSetoran);

        $detailPlastik = $setoran->detailSetoran->firstWhere('kategori_sampah_id', $data['plastik']->id);
        $detailKardus = $setoran->detailSetoran->firstWhere('kategori_sampah_id', $data['kardus']->id);

        // 2. Petugas menimbang berat aktual (5 kg plastik @3000 = 15000 + 2.5 kg kardus @2000 = 5000 => 20000)
        $this->actingAs($data['petugas'])->post(route('petugas.setoran.timbang', $setoran), [
            'berat_aktual' => [
                $detailPlastik->id => 5.00,
                $detailKardus->id => 2.50,
            ],
            'catatan_petugas' => 'Timbangan bersih',
        ])->assertRedirect(route('petugas.setoran.show', $setoran));

        $setoran->refresh();
        $this->assertSame(Setoran::STATUS_DITIMBANG, $setoran->status);
        $this->assertSame(20000, $setoran->total_nilai);
        $this->assertSame('7.50', $setoran->total_berat_aktual);
        $this->assertSame(3000, $detailPlastik->fresh()->harga_per_kg);

        // 3. Admin menaikkan harga plastik menjadi Rp5.000/kg — tidak boleh mengubah setoran yang sudah ditimbang
        $this->actingAs($data['admin'])->post(route('admin.kategori.harga.store', $data['plastik']), [
            'harga_per_kg' => 5000,
        ]);

        $this->assertSame(3000, $detailPlastik->fresh()->harga_per_kg);
        $this->assertSame(20000, $setoran->fresh()->total_nilai);

        // 4. Petugas memvalidasi setoran -> saldo bertambah sekali
        $this->actingAs($data['petugas'])->post(route('petugas.setoran.validasi', $setoran))
            ->assertRedirect(route('petugas.setoran.show', $setoran))
            ->assertSessionHas('success');

        $this->assertSame(Setoran::STATUS_SELESAI, $setoran->fresh()->status);
        $this->assertSame(20000, $data['dompet']->fresh()->saldo);
        $this->assertDatabaseHas('transaksi_saldo', [
            'dompet_id' => $data['dompet']->id,
            'jenis' => TransaksiSaldo::JENIS_SETORAN,
            'jumlah' => 20000,
            'saldo_sebelum' => 0,
            'saldo_sesudah' => 20000,
            'referensi_id' => $setoran->id,
        ]);

        // 5. Validasi dobel tidak menambah saldo dua kali
        $this->actingAs($data['admin'])->post(route('admin.setoran.validasi', $setoran))
            ->assertSessionHas('error');

        $this->assertSame(20000, $data['dompet']->fresh()->saldo);
        $this->assertSame(1, TransaksiSaldo::where('dompet_id', $data['dompet']->id)->count());
    }

    public function test_nasabah_dapat_membatalkan_setoran_diajukan_dan_tidak_bisa_membatalkan_milik_orang_lain(): void
    {
        $data = $this->buatDataDasar();

        $setoran = Setoran::create([
            'kode_setoran' => 'STR-BATAL-01',
            'nasabah_id' => $data['nasabah']->id,
            'status' => Setoran::STATUS_DIAJUKAN,
            'diajukan_pada' => now(),
        ]);

        $nasabahLainUser = User::factory()->create(['role' => User::ROLE_NASABAH]);
        Nasabah::create([
            'user_id' => $nasabahLainUser->id,
            'kode_nasabah' => 'NSB-8002',
        ]);

        $this->actingAs($nasabahLainUser)
            ->get(route('nasabah.setoran.show', $setoran))
            ->assertForbidden();

        $this->actingAs($nasabahLainUser)
            ->post(route('nasabah.setoran.batalkan', $setoran))
            ->assertForbidden();

        $this->actingAs($data['nasabahUser'])
            ->post(route('nasabah.setoran.batalkan', $setoran))
            ->assertRedirect(route('nasabah.setoran.show', $setoran));

        $this->assertSame(Setoran::STATUS_DIBATALKAN, $setoran->fresh()->status);
    }

    public function test_penolakan_setoran_wajib_alasan_dan_tidak_menambah_saldo(): void
    {
        $data = $this->buatDataDasar();

        $setoran = Setoran::create([
            'kode_setoran' => 'STR-TOLAK-01',
            'nasabah_id' => $data['nasabah']->id,
            'status' => Setoran::STATUS_DIAJUKAN,
            'diajukan_pada' => now(),
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran->id,
            'kategori_sampah_id' => $data['plastik']->id,
            'berat_perkiraan' => 2.00,
        ]);

        $this->actingAs($data['petugas'])
            ->post(route('petugas.setoran.tolak', $setoran), ['alasan_penolakan' => ''])
            ->assertSessionHasErrors('alasan_penolakan');

        $this->actingAs($data['petugas'])
            ->post(route('petugas.setoran.tolak', $setoran), [
                'alasan_penolakan' => 'Plastik masih tercampur sisa makanan basah.',
            ])
            ->assertRedirect(route('petugas.setoran.show', $setoran));

        $setoran->refresh();
        $this->assertSame(Setoran::STATUS_DITOLAK, $setoran->status);
        $this->assertSame(0, $data['dompet']->fresh()->saldo);
    }
}
