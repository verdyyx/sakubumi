@extends('layouts.dashboard')

@section('judul', 'Dashboard Nasabah')

@section('content')
<div class="stats-grid">
    <div class="card stat-card">
        <div class="stat-label">Saldo Dompet</div>
        <div class="stat-value text-accent">{{ \App\Support\Format::rupiah($saldo) }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Total Sampah Disetor</div>
        <div class="stat-value">{{ \App\Support\Format::berat($totalBeratKg) }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value">{{ \App\Support\Format::rupiah($totalPendapatan) }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Setoran Selesai</div>
        <div class="stat-value">{{ $jumlahSetoranSelesai }} kali</div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.25rem;">
    <div class="card-header" style="margin-bottom: 0;">
        <div>
            <h2 class="card-title">Profil Singkat Nasabah</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.9rem;">
                Kode Nasabah: <strong style="color: var(--text-primary);">{{ $nasabah->kode_nasabah }}</strong>
                &middot; No. HP: {{ $nasabah->no_hp ?? '-' }}
            </p>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="{{ route('nasabah.setoran.create') }}" class="btn btn-primary btn-sm">+ Ajukan Setoran</a>
            <a href="{{ route('nasabah.dompet.index') }}" class="btn btn-secondary btn-sm">Lihat Dompet</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Setoran Terakhir</h2>
        <a href="{{ route('nasabah.setoran.index') }}" class="btn btn-secondary btn-sm">Semua Setoran</a>
    </div>

    @if ($setoranTerakhir->isEmpty())
        <x-empty-state judul="Belum ada riwayat setoran" deskripsi="Setoran sampah yang Anda ajukan akan tampil di sini." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal Ajuan</th>
                        <th>Item Kategori</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($setoranTerakhir as $setoran)
                        <tr>
                            <td><strong><a href="{{ route('nasabah.setoran.show', $setoran) }}">{{ $setoran->kode_setoran }}</a></strong></td>
                            <td>{{ $setoran->diajukan_pada?->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ $setoran->detailSetoran->pluck('kategoriSampah.nama')->filter()->implode(', ') }}</td>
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
