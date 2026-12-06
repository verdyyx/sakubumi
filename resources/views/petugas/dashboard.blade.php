@extends('layouts.dashboard')

@section('judul', 'Dashboard Petugas')

@section('content')
<div class="stats-grid">
    <div class="card stat-card">
        <div class="stat-label">Menunggu Timbang</div>
        <div class="stat-value text-accent">{{ $menungguTimbang }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Menunggu Validasi</div>
        <div class="stat-value">{{ $menungguValidasi }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Ditimbang Hari Ini</div>
        <div class="stat-value">{{ $ditimbangHariIni }}</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Selesai Hari Ini</div>
        <div class="stat-value">{{ $selesaiHariIni }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Antrean Setoran Aktif</h2>
        <a href="{{ route('petugas.antrean') }}" class="btn btn-primary btn-sm">Buka Semua Antrean</a>
    </div>

    @if ($antreanTerbaru->isEmpty())
        <x-empty-state judul="Antrean setoran kosong" deskripsi="Belum ada setoran nasabah yang menunggu penimbangan atau validasi." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nasabah</th>
                        <th>Tanggal Ajuan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($antreanTerbaru as $setoran)
                        <tr>
                            <td><strong><a href="{{ route('petugas.setoran.show', $setoran) }}">{{ $setoran->kode_setoran }}</a></strong></td>
                            <td>{{ $setoran->nasabah->user->name ?? '-' }}</td>
                            <td>{{ $setoran->diajukan_pada?->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ $setoran->detailSetoran->pluck('kategoriSampah.nama')->filter()->implode(', ') }}</td>
                            <td><x-status-badge :status="$setoran->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
