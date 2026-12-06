@extends('layouts.dashboard')

@section('judul', 'Dashboard Admin')

@section('content')
<div class="stats-grid">
    <div class="card stat-card">
        <div class="stat-label">Total Sampah Terkumpul</div>
        <div class="stat-value text-accent">{{ \App\Support\Format::berat($totalSampahKg) }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Transaksi Selesai</div>
        <div class="stat-value">{{ $totalTransaksi }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Total Nilai Ekonomi</div>
        <div class="stat-value">{{ \App\Support\Format::rupiah($totalNilaiEkonomi) }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Total Saldo Nasabah</div>
        <div class="stat-value">{{ \App\Support\Format::rupiah($totalSaldoNasabah) }}</div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom: 1.25rem;">
    <div class="card">
        <div class="stat-label">Nasabah Aktif</div>
        <div class="stat-value">{{ $jumlahNasabahAktif }} akun</div>
    </div>
    <div class="card" style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
        <div>
            <div class="stat-label">Pencairan Menunggu Verifikasi</div>
            <div class="stat-value">{{ $pencairanMenunggu }} pengajuan</div>
        </div>
        <a href="{{ route('admin.pencairan.index') }}" class="btn btn-primary btn-sm">Verifikasi</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Setoran Terbaru</h2>
        <a href="{{ route('admin.setoran.index') }}" class="btn btn-secondary btn-sm">Semua Setoran</a>
    </div>

    @if ($setoranTerbaru->isEmpty())
        <x-empty-state judul="Belum ada setoran" deskripsi="Transaksi setoran nasabah akan muncul di sini." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nasabah</th>
                        <th>Tanggal</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($setoranTerbaru as $setoran)
                        <tr>
                            <td><strong><a href="{{ route('admin.setoran.show', $setoran) }}">{{ $setoran->kode_setoran }}</a></strong></td>
                            <td>{{ $setoran->nasabah->user->name ?? '-' }}</td>
                            <td>{{ $setoran->diajukan_pada?->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</td>
                            <td><x-status-badge :status="$setoran->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
