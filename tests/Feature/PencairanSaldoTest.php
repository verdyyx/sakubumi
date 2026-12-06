<?php

namespace Tests\Feature;

use App\Models\Dompet;
use App\Models\Nasabah;
use App\Models\Pencairan;
use App\Models\TransaksiSaldo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PencairanSaldoTest extends TestCase
{
    use RefreshDatabase;

    private function buatNasabahDenganSaldo(int $saldo = 50000): array
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $nasabahUser = User::factory()->create(['role' => User::ROLE_NASABAH]);
        $nasabah = Nasabah::create([
            'user_id' => $nasabahUser->id,
            'kode_nasabah' => 'NSB-9101',
        ]);
        $dompet = Dompet::create([
            'nasabah_id' => $nasabah->id,
            'saldo' => $saldo,
        ]);

        return compact('admin', 'nasabahUser', 'nasabah', 'dompet');
    }

    public function test_pencairan_gagal_jika_di_bawah_minimum_atau_melebihi_saldo(): void
    {
        $data = $this->buatNasabahDenganSaldo(25000);

        $this->actingAs($data['nasabahUser'])
            ->post('/nasabah/pencairan', [
                'jumlah' => 5000,
                'metode' => Pencairan::METODE_TUNAI,
            ])
            ->assertSessionHasErrors('jumlah');

        $this->actingAs($data['nasabahUser'])
            ->post('/nasabah/pencairan', [
                'jumlah' => 30000,
                'metode' => Pencairan::METODE_TUNAI,
            ])
            ->assertSessionHas('error');

        $this->assertSame(25000, $data['dompet']->fresh()->saldo);
        $this->assertDatabaseCount('pencairan', 0);
    }

    public function test_ajukan_pencairan_langsung_menahan_saldo_dan_admin_bisa_setujui_serta_bayar(): void
    {
        $data = $this->buatNasabahDenganSaldo(50000);

        $response = $this->actingAs($data['nasabahUser'])->post('/nasabah/pencairan', [
            'jumlah' => 30000,
            'metode' => Pencairan::METODE_TRANSFER_BANK,
            'nama_penyedia' => 'BCA',
            'nomor_tujuan' => '1234567890',
            'atas_nama' => 'Nasabah Satu',
        ]);

        $pencairan = Pencairan::firstOrFail();
        $response->assertRedirect(route('nasabah.pencairan.show', $pencairan));

        $this->assertSame(Pencairan::STATUS_DIAJUKAN, $pencairan->status);
        $this->assertSame(20000, $data['dompet']->fresh()->saldo);
        $this->assertDatabaseHas('transaksi_saldo', [
            'dompet_id' => $data['dompet']->id,
            'jenis' => TransaksiSaldo::JENIS_PENCAIRAN,
            'jumlah' => 30000,
            'saldo_sebelum' => 50000,
            'saldo_sesudah' => 20000,
            'referensi_id' => $pencairan->id,
        ]);

        $this->actingAs($data['admin'])
            ->post(route('admin.pencairan.setujui', $pencairan), ['catatan_admin' => 'Siap transfer'])
            ->assertRedirect(route('admin.pencairan.show', $pencairan));

        $this->assertSame(Pencairan::STATUS_DISETUJUI, $pencairan->fresh()->status);

        $this->actingAs($data['admin'])
            ->post(route('admin.pencairan.bayar', $pencairan), ['catatan_admin' => 'Transfer berhasil'])
            ->assertRedirect(route('admin.pencairan.show', $pencairan));

        $this->assertSame(Pencairan::STATUS_DIBAYAR, $pencairan->fresh()->status);
        $this->assertSame(20000, $data['dompet']->fresh()->saldo);
    }

    public function test_penolakan_pencairan_mengembalikan_saldo_dan_tolak_ganda_tidak_mengembalikan_dua_kali(): void
    {
        $data = $this->buatNasabahDenganSaldo(40000);

        $this->actingAs($data['nasabahUser'])->post('/nasabah/pencairan', [
            'jumlah' => 15000,
            'metode' => Pencairan::METODE_E_WALLET,
            'nama_penyedia' => 'GoPay',
            'nomor_tujuan' => '08123456789',
            'atas_nama' => 'Siti',
        ]);

        $pencairan = Pencairan::firstOrFail();
        $this->assertSame(25000, $data['dompet']->fresh()->saldo);

        // Wajib alasan saat menolak
        $this->actingAs($data['admin'])
            ->post(route('admin.pencairan.tolak', $pencairan), ['catatan_admin' => ''])
            ->assertSessionHasErrors('catatan_admin');

        // Tolak sah -> saldo kembali 25000 + 15000 = 40000
        $this->actingAs($data['admin'])
            ->post(route('admin.pencairan.tolak', $pencairan), [
                'catatan_admin' => 'Nomor e-wallet tidak terdaftar.',
            ])
            ->assertRedirect(route('admin.pencairan.show', $pencairan));

        $this->assertSame(Pencairan::STATUS_DITOLAK, $pencairan->fresh()->status);
        $this->assertSame(40000, $data['dompet']->fresh()->saldo);
        $this->assertDatabaseHas('transaksi_saldo', [
            'dompet_id' => $data['dompet']->id,
            'jenis' => TransaksiSaldo::JENIS_PENGEMBALIAN,
            'jumlah' => 15000,
            'saldo_sebelum' => 25000,
            'saldo_sesudah' => 40000,
            'referensi_id' => $pencairan->id,
        ]);

        // Penolakan kedua kali tidak boleh mengembalikan saldo lagi
        $this->actingAs($data['admin'])
            ->post(route('admin.pencairan.tolak', $pencairan), [
                'catatan_admin' => 'Coba tolak dua kali.',
            ])
            ->assertSessionHas('error');

        $this->assertSame(40000, $data['dompet']->fresh()->saldo);
        $this->assertSame(
            1,
            TransaksiSaldo::where('dompet_id', $data['dompet']->id)
                ->where('jenis', TransaksiSaldo::JENIS_PENGEMBALIAN)
                ->count()
        );
    }

    public function test_pembatasan_akses_pencairan_antar_nasabah_dan_admin(): void
    {
        $data = $this->buatNasabahDenganSaldo(40000);

        $this->actingAs($data['nasabahUser'])->post('/nasabah/pencairan', [
            'jumlah' => 10000,
            'metode' => Pencairan::METODE_TUNAI,
        ]);
        $pencairan = Pencairan::firstOrFail();

        $nasabahLainUser = User::factory()->create(['role' => User::ROLE_NASABAH]);
        Nasabah::create([
            'user_id' => $nasabahLainUser->id,
            'kode_nasabah' => 'NSB-9102',
        ]);

        $this->actingAs($nasabahLainUser)
            ->get(route('nasabah.pencairan.show', $pencairan))
            ->assertForbidden();

        $this->actingAs($data['nasabahUser'])
            ->get(route('admin.pencairan.index'))
            ->assertForbidden();
    }
}
