<?php

namespace App\Services;

use App\Models\Dompet;
use App\Models\Nasabah;
use App\Models\Pencairan;
use App\Models\TransaksiSaldo;
use App\Models\User;
use App\Support\Format;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PencairanService
{
    public function __construct(
        private readonly ActivityLogService $activityLog
    ) {
    }

    public function ajukan(Nasabah $nasabah, array $data, User $pelaku): Pencairan
    {
        $minimum = (int) config('sakubumi.minimum_pencairan', 10000);
        $jumlah = (int) $data['jumlah'];

        if ($jumlah < $minimum) {
            throw new DomainException('Jumlah pencairan minimal ' . Format::rupiah($minimum) . '.');
        }

        return DB::transaction(function () use ($nasabah, $data, $pelaku, $jumlah) {
            $dompet = Dompet::where('nasabah_id', $nasabah->id)
                ->lockForUpdate()
                ->firstOrFail();

            $saldoSebelum = (int) $dompet->saldo;
            if ($jumlah > $saldoSebelum) {
                throw new DomainException('Saldo Anda tidak mencukupi. Saldo tersedia: ' . Format::rupiah($saldoSebelum) . '.');
            }

            $saldoSesudah = $saldoSebelum - $jumlah;
            $dompet->update(['saldo' => $saldoSesudah]);

            $metode = $data['metode'];
            $adalahTunai = $metode === Pencairan::METODE_TUNAI;

            $pencairan = Pencairan::create([
                'kode_pencairan' => $this->buatKodeUnik(),
                'nasabah_id' => $nasabah->id,
                'jumlah' => $jumlah,
                'metode' => $metode,
                'nama_penyedia' => $adalahTunai ? null : trim((string) ($data['nama_penyedia'] ?? '')),
                'nomor_tujuan' => $adalahTunai ? null : trim((string) ($data['nomor_tujuan'] ?? '')),
                'atas_nama' => $adalahTunai
                    ? ($data['atas_nama'] ? trim((string) $data['atas_nama']) : $pelaku->name)
                    : trim((string) ($data['atas_nama'] ?? '')),
                'status' => Pencairan::STATUS_DIAJUKAN,
                'diajukan_pada' => now(),
            ]);

            TransaksiSaldo::create([
                'dompet_id' => $dompet->id,
                'jenis' => TransaksiSaldo::JENIS_PENCAIRAN,
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'referensi_type' => Pencairan::class,
                'referensi_id' => $pencairan->id,
                'keterangan' => 'Penahanan saldo untuk pengajuan pencairan ' . $pencairan->kode_pencairan,
                'dibuat_oleh' => $pelaku->id,
                'created_at' => now(),
            ]);

            $this->activityLog->catat(
                aksi: 'ajukan_pencairan',
                deskripsi: 'Nasabah mengajukan pencairan ' . $pencairan->kode_pencairan . ' sebesar ' . Format::rupiah($jumlah) . '.',
                target: $pencairan,
                dataLama: ['saldo' => $saldoSebelum],
                dataBaru: ['saldo' => $saldoSesudah, 'jumlah' => $jumlah, 'metode' => $metode],
                userId: $pelaku->id
            );

            return $pencairan;
        });
    }

    public function setujui(Pencairan $pencairan, User $admin, ?string $catatanAdmin = null): Pencairan
    {
        return DB::transaction(function () use ($pencairan, $admin, $catatanAdmin) {
            $locked = Pencairan::whereKey($pencairan->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Pencairan::STATUS_DIAJUKAN) {
                throw new DomainException('Hanya pengajuan pencairan berstatus diajukan yang dapat disetujui.');
            }

            $locked->update([
                'status' => Pencairan::STATUS_DISETUJUI,
                'catatan_admin' => $catatanAdmin ? trim($catatanAdmin) : $locked->catatan_admin,
                'diproses_oleh' => $admin->id,
                'diproses_pada' => now(),
            ]);

            $this->activityLog->catat(
                aksi: 'setujui_pencairan',
                deskripsi: 'Menyetujui pengajuan pencairan ' . $locked->kode_pencairan . ' sebesar ' . Format::rupiah($locked->jumlah) . '.',
                target: $locked,
                userId: $admin->id
            );

            return $locked;
        });
    }

    public function tandaiDibayar(Pencairan $pencairan, User $admin, ?string $catatanAdmin = null): Pencairan
    {
        return DB::transaction(function () use ($pencairan, $admin, $catatanAdmin) {
            $locked = Pencairan::whereKey($pencairan->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [Pencairan::STATUS_DIAJUKAN, Pencairan::STATUS_DISETUJUI], true)) {
                throw new DomainException('Pencairan dengan status "' . $locked->labelStatus() . '" tidak dapat ditandai dibayar.');
            }

            $locked->update([
                'status' => Pencairan::STATUS_DIBAYAR,
                'catatan_admin' => $catatanAdmin ? trim($catatanAdmin) : $locked->catatan_admin,
                'diproses_oleh' => $admin->id,
                'diproses_pada' => now(),
            ]);

            $this->activityLog->catat(
                aksi: 'bayar_pencairan',
                deskripsi: 'Menandai pencairan ' . $locked->kode_pencairan . ' telah dibayarkan sebesar ' . Format::rupiah($locked->jumlah) . '.',
                target: $locked,
                userId: $admin->id
            );

            return $locked;
        });
    }

    public function tolak(Pencairan $pencairan, User $admin, string $catatanAdmin): Pencairan
    {
        return DB::transaction(function () use ($pencairan, $admin, $catatanAdmin) {
            $locked = Pencairan::whereKey($pencairan->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [Pencairan::STATUS_DIAJUKAN, Pencairan::STATUS_DISETUJUI], true)) {
                throw new DomainException('Pencairan dengan status "' . $locked->labelStatus() . '" tidak dapat ditolak.');
            }

            $dompet = Dompet::where('nasabah_id', $locked->nasabah_id)
                ->lockForUpdate()
                ->firstOrFail();

            $saldoSebelum = (int) $dompet->saldo;
            $jumlah = (int) $locked->jumlah;
            $saldoSesudah = $saldoSebelum + $jumlah;

            $dompet->update(['saldo' => $saldoSesudah]);

            TransaksiSaldo::create([
                'dompet_id' => $dompet->id,
                'jenis' => TransaksiSaldo::JENIS_PENGEMBALIAN,
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'referensi_type' => Pencairan::class,
                'referensi_id' => $locked->id,
                'keterangan' => 'Pengembalian saldo karena pencairan ' . $locked->kode_pencairan . ' ditolak',
                'dibuat_oleh' => $admin->id,
                'created_at' => now(),
            ]);

            $locked->update([
                'status' => Pencairan::STATUS_DITOLAK,
                'catatan_admin' => trim($catatanAdmin),
                'diproses_oleh' => $admin->id,
                'diproses_pada' => now(),
            ]);

            $this->activityLog->catat(
                aksi: 'tolak_pencairan',
                deskripsi: 'Menolak pencairan ' . $locked->kode_pencairan . ' dan mengembalikan saldo ' . Format::rupiah($jumlah) . '. Alasan: ' . trim($catatanAdmin),
                target: $locked,
                dataLama: ['saldo_nasabah' => $saldoSebelum],
                dataBaru: ['saldo_nasabah' => $saldoSesudah, 'alasan' => trim($catatanAdmin)],
                userId: $admin->id
            );

            return $locked;
        });
    }

    private function buatKodeUnik(): string
    {
        do {
            $kode = 'PCR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Pencairan::where('kode_pencairan', $kode)->exists());

        return $kode;
    }
}
