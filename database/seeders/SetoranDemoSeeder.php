<?php

namespace Database\Seeders;

use App\Models\DetailSetoran;
use App\Models\KategoriSampah;
use App\Models\LogAktivitas;
use App\Models\Nasabah;
use App\Models\Pencairan;
use App\Models\Setoran;
use App\Models\TransaksiSaldo;
use App\Models\User;
use Illuminate\Database\Seeder;

class SetoranDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Setoran::count() > 0) {
            return;
        }

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $petugas1 = User::where('email', 'petugas1@sakubumi.id')->firstOrFail();
        $petugas2 = User::where('email', 'petugas2@sakubumi.id')->firstOrFail();

        $siti = Nasabah::where('kode_nasabah', 'NSB-0001')->with('dompet')->firstOrFail();
        $budi = Nasabah::where('kode_nasabah', 'NSB-0002')->with('dompet')->firstOrFail();
        $rina = Nasabah::where('kode_nasabah', 'NSB-0003')->with('dompet')->firstOrFail();
        $andi = Nasabah::where('kode_nasabah', 'NSB-0004')->with('dompet')->firstOrFail();

        $plastik = KategoriSampah::where('slug', 'plastik')->with('hargaAktif')->firstOrFail();
        $kardus = KategoriSampah::where('slug', 'kertas-dan-kardus')->with('hargaAktif')->firstOrFail();
        $logam = KategoriSampah::where('slug', 'logam')->with('hargaAktif')->firstOrFail();
        $kaca = KategoriSampah::where('slug', 'botol-kaca')->with('hargaAktif')->firstOrFail();

        // 1. Setoran SELESAI untuk Siti (5 kg plastik @3000 = 15000 + 5 kg kardus @2200 = 11000 => 26000)
        $setoran1 = Setoran::create([
            'kode_setoran' => 'STR-DEMO-0001',
            'nasabah_id' => $siti->id,
            'status' => Setoran::STATUS_SELESAI,
            'catatan_nasabah' => 'Botol plastik dan kardus sudah dipilah dan dikeringkan.',
            'catatan_petugas' => 'Kondisi bersih dan kering.',
            'petugas_id' => $petugas1->id,
            'divalidasi_oleh' => $petugas1->id,
            'diajukan_pada' => now()->subDays(5),
            'ditimbang_pada' => now()->subDays(5)->addHours(2),
            'divalidasi_pada' => now()->subDays(5)->addHours(3),
            'total_nilai' => 26000,
            'total_berat_aktual' => 10.00,
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran1->id,
            'kategori_sampah_id' => $plastik->id,
            'berat_perkiraan' => 4.50,
            'berat_aktual' => 5.00,
            'harga_per_kg' => 3000,
            'subtotal' => 15000,
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran1->id,
            'kategori_sampah_id' => $kardus->id,
            'berat_perkiraan' => 5.00,
            'berat_aktual' => 5.00,
            'harga_per_kg' => 2200,
            'subtotal' => 11000,
        ]);

        $saldoSiti = $siti->dompet->saldo;
        $siti->dompet->update(['saldo' => $saldoSiti + 26000]);
        TransaksiSaldo::create([
            'dompet_id' => $siti->dompet->id,
            'jenis' => TransaksiSaldo::JENIS_SETORAN,
            'jumlah' => 26000,
            'saldo_sebelum' => $saldoSiti,
            'saldo_sesudah' => $saldoSiti + 26000,
            'referensi_type' => Setoran::class,
            'referensi_id' => $setoran1->id,
            'keterangan' => 'Validasi setoran ' . $setoran1->kode_setoran,
            'dibuat_oleh' => $petugas1->id,
            'created_at' => now()->subDays(5)->addHours(3),
        ]);

        // 2. Setoran SELESAI untuk Budi (3 kg logam @8500 = 25500)
        $setoran2 = Setoran::create([
            'kode_setoran' => 'STR-DEMO-0002',
            'nasabah_id' => $budi->id,
            'status' => Setoran::STATUS_SELESAI,
            'catatan_nasabah' => 'Kaleng bekas minuman sudah dipipihkan.',
            'catatan_petugas' => 'Timbangan sesuai.',
            'petugas_id' => $petugas2->id,
            'divalidasi_oleh' => $admin->id,
            'diajukan_pada' => now()->subDays(3),
            'ditimbang_pada' => now()->subDays(3)->addHours(1),
            'divalidasi_pada' => now()->subDays(3)->addHours(2),
            'total_nilai' => 25500,
            'total_berat_aktual' => 3.00,
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran2->id,
            'kategori_sampah_id' => $logam->id,
            'berat_perkiraan' => 2.80,
            'berat_aktual' => 3.00,
            'harga_per_kg' => 8500,
            'subtotal' => 25500,
        ]);

        $saldoBudi = $budi->dompet->saldo;
        $budi->dompet->update(['saldo' => $saldoBudi + 25500]);
        TransaksiSaldo::create([
            'dompet_id' => $budi->dompet->id,
            'jenis' => TransaksiSaldo::JENIS_SETORAN,
            'jumlah' => 25500,
            'saldo_sebelum' => $saldoBudi,
            'saldo_sesudah' => $saldoBudi + 25500,
            'referensi_type' => Setoran::class,
            'referensi_id' => $setoran2->id,
            'keterangan' => 'Validasi setoran ' . $setoran2->kode_setoran,
            'dibuat_oleh' => $admin->id,
            'created_at' => now()->subDays(3)->addHours(2),
        ]);

        // 3. Setoran DITIMBANG untuk Rina (menunggu validasi)
        $setoran3 = Setoran::create([
            'kode_setoran' => 'STR-DEMO-0003',
            'nasabah_id' => $rina->id,
            'status' => Setoran::STATUS_DITIMBANG,
            'catatan_nasabah' => 'Botol kaca sirup dan plastik.',
            'catatan_petugas' => 'Sudah ditimbang, siap validasi.',
            'petugas_id' => $petugas1->id,
            'diajukan_pada' => now()->subDay(),
            'ditimbang_pada' => now()->subHours(5),
            'total_nilai' => 12000,
            'total_berat_aktual' => 6.00,
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran3->id,
            'kategori_sampah_id' => $plastik->id,
            'berat_perkiraan' => 2.00,
            'berat_aktual' => 2.00,
            'harga_per_kg' => 3000,
            'subtotal' => 6000,
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran3->id,
            'kategori_sampah_id' => $kaca->id,
            'berat_perkiraan' => 3.50,
            'berat_aktual' => 4.00,
            'harga_per_kg' => 1500,
            'subtotal' => 6000,
        ]);

        // 4. Setoran DIAJUKAN untuk Siti & Andi
        $setoran4 = Setoran::create([
            'kode_setoran' => 'STR-DEMO-0004',
            'nasabah_id' => $siti->id,
            'status' => Setoran::STATUS_DIAJUKAN,
            'catatan_nasabah' => 'Siap diantar sore ini pukul 16.00.',
            'diajukan_pada' => now()->subHours(3),
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran4->id,
            'kategori_sampah_id' => $plastik->id,
            'berat_perkiraan' => 3.50,
        ]);

        $setoran5 = Setoran::create([
            'kode_setoran' => 'STR-DEMO-0005',
            'nasabah_id' => $andi->id,
            'status' => Setoran::STATUS_DIAJUKAN,
            'catatan_nasabah' => 'Kardus bekas pindahan rumah.',
            'diajukan_pada' => now()->subHours(1),
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran5->id,
            'kategori_sampah_id' => $kardus->id,
            'berat_perkiraan' => 7.00,
        ]);

        // 5. Setoran DITOLAK untuk Andi
        $setoran6 = Setoran::create([
            'kode_setoran' => 'STR-DEMO-0006',
            'nasabah_id' => $andi->id,
            'status' => Setoran::STATUS_DITOLAK,
            'catatan_nasabah' => 'Kardus campuran.',
            'alasan_penolakan' => 'Kardus dalam kondisi basah dan tercampur minyak makanan.',
            'petugas_id' => $petugas2->id,
            'divalidasi_oleh' => $petugas2->id,
            'diajukan_pada' => now()->subDays(4),
            'divalidasi_pada' => now()->subDays(4)->addHours(2),
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran6->id,
            'kategori_sampah_id' => $kardus->id,
            'berat_perkiraan' => 2.50,
        ]);

        // 6. Setoran DIBATALKAN untuk Rina
        $setoran7 = Setoran::create([
            'kode_setoran' => 'STR-DEMO-0007',
            'nasabah_id' => $rina->id,
            'status' => Setoran::STATUS_DIBATALKAN,
            'catatan_nasabah' => 'Batal karena belum sempat dipilah ulang.',
            'diajukan_pada' => now()->subDays(2),
        ]);

        DetailSetoran::create([
            'setoran_id' => $setoran7->id,
            'kategori_sampah_id' => $plastik->id,
            'berat_perkiraan' => 1.50,
        ]);

        // 7. Contoh pencairan diajukan oleh Siti Rp10.000 (saldo Siti turun 26000 -> 16000)
        $saldoSitiTerbaru = $siti->dompet->fresh()->saldo;
        $pencairan = Pencairan::create([
            'kode_pencairan' => 'PCR-DEMO-0001',
            'nasabah_id' => $siti->id,
            'jumlah' => 10000,
            'metode' => Pencairan::METODE_E_WALLET,
            'nama_penyedia' => 'GoPay',
            'nomor_tujuan' => '081234567801',
            'atas_nama' => 'Siti Aminah',
            'status' => Pencairan::STATUS_DIAJUKAN,
            'diajukan_pada' => now()->subHours(6),
        ]);

        $siti->dompet->update(['saldo' => $saldoSitiTerbaru - 10000]);
        TransaksiSaldo::create([
            'dompet_id' => $siti->dompet->id,
            'jenis' => TransaksiSaldo::JENIS_PENCAIRAN,
            'jumlah' => 10000,
            'saldo_sebelum' => $saldoSitiTerbaru,
            'saldo_sesudah' => $saldoSitiTerbaru - 10000,
            'referensi_type' => Pencairan::class,
            'referensi_id' => $pencairan->id,
            'keterangan' => 'Pengajuan pencairan ' . $pencairan->kode_pencairan,
            'dibuat_oleh' => $siti->user_id,
            'created_at' => now()->subHours(6),
        ]);

        LogAktivitas::create([
            'user_id' => $petugas1->id,
            'aksi' => 'validasi_setoran',
            'target_type' => Setoran::class,
            'target_id' => $setoran1->id,
            'deskripsi' => 'Memvalidasi setoran ' . $setoran1->kode_setoran . ' senilai Rp26.000',
            'created_at' => now()->subDays(5)->addHours(3),
        ]);
    }
}
