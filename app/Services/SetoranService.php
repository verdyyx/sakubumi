<?php

namespace App\Services;

use App\Models\DetailSetoran;
use App\Models\Dompet;
use App\Models\HargaSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use App\Models\TransaksiSaldo;
use App\Models\User;
use App\Support\Format;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SetoranService
{
    public function __construct(
        private readonly ActivityLogService $activityLog
    ) {
    }

    /**
     * @param array<int, array{kategori_sampah_id:int, berat_perkiraan:float|string}> $items
     */
    public function ajukan(Nasabah $nasabah, array $items, ?string $catatanNasabah = null): Setoran
    {
        return DB::transaction(function () use ($nasabah, $items, $catatanNasabah) {
            $setoran = Setoran::create([
                'kode_setoran' => $this->buatKodeUnik(),
                'nasabah_id' => $nasabah->id,
                'status' => Setoran::STATUS_DIAJUKAN,
                'catatan_nasabah' => $catatanNasabah ? trim($catatanNasabah) : null,
                'diajukan_pada' => now(),
                'total_nilai' => 0,
            ]);

            foreach ($items as $item) {
                DetailSetoran::create([
                    'setoran_id' => $setoran->id,
                    'kategori_sampah_id' => (int) $item['kategori_sampah_id'],
                    'berat_perkiraan' => round((float) $item['berat_perkiraan'], 2),
                ]);
            }

            return $setoran->load('detailSetoran.kategoriSampah');
        });
    }

    public function batalkanOlehNasabah(Setoran $setoran, User $pelaku): Setoran
    {
        return DB::transaction(function () use ($setoran, $pelaku) {
            $locked = Setoran::whereKey($setoran->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Setoran::STATUS_DIAJUKAN) {
                throw new DomainException('Setoran hanya dapat dibatalkan selama berstatus diajukan.');
            }

            $locked->update([
                'status' => Setoran::STATUS_DIBATALKAN,
            ]);

            $this->activityLog->catat(
                aksi: 'batal_setoran',
                deskripsi: 'Nasabah membatalkan setoran ' . $locked->kode_setoran . '.',
                target: $locked,
                userId: $pelaku->id
            );

            return $locked;
        });
    }

    /**
     * @param array<int, float|int|string> $beratAktualPerDetail Map [detail_setoran_id => berat_aktual]
     */
    public function timbang(
        Setoran $setoran,
        User $petugas,
        array $beratAktualPerDetail,
        ?string $catatanPetugas = null
    ): Setoran {
        return DB::transaction(function () use ($setoran, $petugas, $beratAktualPerDetail, $catatanPetugas) {
            $locked = Setoran::whereKey($setoran->id)
                ->with('detailSetoran.kategoriSampah')
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($locked->status, [Setoran::STATUS_DIAJUKAN, Setoran::STATUS_DITIMBANG], true)) {
                throw new DomainException('Setoran yang sudah selesai, ditolak, atau dibatalkan tidak dapat ditimbang ulang.');
            }

            $waktuSekarang = now();
            $totalNilai = 0;
            $totalBeratAktual = 0.0;

            foreach ($locked->detailSetoran as $detail) {
                if (! array_key_exists($detail->id, $beratAktualPerDetail)) {
                    throw new DomainException('Berat aktual untuk kategori "' . ($detail->kategoriSampah->nama ?? 'item') . '" wajib diisi.');
                }

                $beratAktual = round((float) $beratAktualPerDetail[$detail->id], 2);
                if ($beratAktual <= 0) {
                    throw new DomainException('Berat aktual harus lebih besar dari 0 kg.');
                }

                $hargaAktif = HargaSampah::query()
                    ->where('kategori_sampah_id', $detail->kategori_sampah_id)
                    ->where('berlaku_mulai', '<=', $waktuSekarang)
                    ->orderByDesc('berlaku_mulai')
                    ->orderByDesc('id')
                    ->first();

                if (! $hargaAktif) {
                    throw new DomainException('Harga aktif untuk kategori "' . ($detail->kategoriSampah->nama ?? '-') . '" belum diatur.');
                }

                $hargaPerKg = (int) $hargaAktif->harga_per_kg;
                $subtotal = (int) round($beratAktual * $hargaPerKg);

                $detail->update([
                    'berat_aktual' => $beratAktual,
                    'harga_per_kg' => $hargaPerKg,
                    'subtotal' => $subtotal,
                ]);

                $totalNilai += $subtotal;
                $totalBeratAktual += $beratAktual;
            }

            $locked->update([
                'status' => Setoran::STATUS_DITIMBANG,
                'petugas_id' => $petugas->id,
                'catatan_petugas' => $catatanPetugas ? trim($catatanPetugas) : $locked->catatan_petugas,
                'ditimbang_pada' => $waktuSekarang,
                'total_nilai' => $totalNilai,
                'total_berat_aktual' => round($totalBeratAktual, 2),
            ]);

            $this->activityLog->catat(
                aksi: 'timbang_setoran',
                deskripsi: 'Menimbang setoran ' . $locked->kode_setoran . ' dengan total ' . Format::berat($totalBeratAktual) . ' (' . Format::rupiah($totalNilai) . ').',
                target: $locked,
                dataBaru: [
                    'total_berat_aktual' => round($totalBeratAktual, 2),
                    'total_nilai' => $totalNilai,
                ],
                userId: $petugas->id
            );

            return $locked->fresh('detailSetoran.kategoriSampah');
        });
    }

    public function validasi(Setoran $setoran, User $validator): Setoran
    {
        return DB::transaction(function () use ($setoran, $validator) {
            $locked = Setoran::whereKey($setoran->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Setoran::STATUS_DITIMBANG) {
                if ($locked->status === Setoran::STATUS_SELESAI) {
                    throw new DomainException('Setoran ini sudah divalidasi sebelumnya.');
                }
                throw new DomainException('Setoran hanya dapat divalidasi setelah ditimbang.');
            }

            $dompet = Dompet::where('nasabah_id', $locked->nasabah_id)
                ->lockForUpdate()
                ->firstOrFail();

            $saldoSebelum = (int) $dompet->saldo;
            $jumlah = (int) $locked->total_nilai;
            $saldoSesudah = $saldoSebelum + $jumlah;

            $dompet->update([
                'saldo' => $saldoSesudah,
            ]);

            TransaksiSaldo::create([
                'dompet_id' => $dompet->id,
                'jenis' => TransaksiSaldo::JENIS_SETORAN,
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'referensi_type' => Setoran::class,
                'referensi_id' => $locked->id,
                'keterangan' => 'Validasi setoran ' . $locked->kode_setoran,
                'dibuat_oleh' => $validator->id,
                'created_at' => now(),
            ]);

            $locked->update([
                'status' => Setoran::STATUS_SELESAI,
                'divalidasi_oleh' => $validator->id,
                'divalidasi_pada' => now(),
            ]);

            $this->activityLog->catat(
                aksi: 'validasi_setoran',
                deskripsi: 'Memvalidasi setoran ' . $locked->kode_setoran . ' senilai ' . Format::rupiah($jumlah) . '.',
                target: $locked,
                dataLama: ['saldo_nasabah' => $saldoSebelum],
                dataBaru: ['saldo_nasabah' => $saldoSesudah, 'total_nilai' => $jumlah],
                userId: $validator->id
            );

            return $locked;
        });
    }

    public function tolak(Setoran $setoran, User $validator, string $alasan): Setoran
    {
        return DB::transaction(function () use ($setoran, $validator, $alasan) {
            $locked = Setoran::whereKey($setoran->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [Setoran::STATUS_DIAJUKAN, Setoran::STATUS_DITIMBANG], true)) {
                throw new DomainException('Setoran dengan status "' . $locked->labelStatus() . '" tidak dapat ditolak.');
            }

            $locked->update([
                'status' => Setoran::STATUS_DITOLAK,
                'alasan_penolakan' => trim($alasan),
                'divalidasi_oleh' => $validator->id,
                'divalidasi_pada' => now(),
            ]);

            $this->activityLog->catat(
                aksi: 'tolak_setoran',
                deskripsi: 'Menolak setoran ' . $locked->kode_setoran . '. Alasan: ' . trim($alasan),
                target: $locked,
                dataBaru: ['alasan_penolakan' => trim($alasan)],
                userId: $validator->id
            );

            return $locked;
        });
    }

    private function buatKodeUnik(): string
    {
        do {
            $kode = 'STR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Setoran::where('kode_setoran', $kode)->exists());

        return $kode;
    }
}
