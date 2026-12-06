@extends('layouts.dashboard')

@section('judul', 'Antrean Setoran Nasabah')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Setoran Menunggu Penimbangan &amp; Validasi</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Periksa kondisi sampah, catat berat aktual, lalu validasi agar saldo nasabah bertambah.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('petugas.antrean') }}" class="filter-bar">
        <input
            type="search"
            name="cari"
            value="{{ $cari }}"
            class="form-control"
            placeholder="Cari kode setoran atau nama nasabah..."
            aria-label="Cari kode setoran atau nama nasabah"
        >
        <select name="status" class="form-select" aria-label="Filter status antrean">
            <option value="">Semua Antrean (Diajukan &amp; Ditimbang)</option>
            <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
            <option value="ditimbang" @selected($status === 'ditimbang')>Ditimbang</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Terapkan</button>
        @if ($cari !== '' || $status !== '')
            <a href="{{ route('petugas.antrean') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarSetoran->isEmpty())
        <x-empty-state judul="Antrean sedang kosong" deskripsi="Belum ada pengajuan setoran baru yang menunggu penimbangan atau validasi." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nasabah</th>
                        <th>Tanggal Ajuan</th>
                        <th>Kategori Sampah</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarSetoran as $setoran)
                        <tr>
                            <td><strong>{{ $setoran->kode_setoran }}</strong></td>
                            <td>
                                <div>{{ $setoran->nasabah->user->name ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $setoran->nasabah->kode_nasabah ?? '' }}</div>
                            </td>
                            <td>{{ $setoran->diajukan_pada?->translatedFormat('d M Y, H:i') }}</td>
                            <td>{{ $setoran->detailSetoran->pluck('kategoriSampah.nama')->filter()->implode(', ') }}</td>
                            <td>{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</td>
                            <td><x-status-badge :status="$setoran->status" /></td>
                            <td>
                                <a href="{{ route('petugas.setoran.show', $setoran) }}" class="btn btn-primary btn-sm">
                                    {{ $setoran->status === \App\Models\Setoran::STATUS_DIAJUKAN ? 'Timbang' : 'Periksa & Validasi' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $daftarSetoran->links('components.pagination') }}
    @endif
</div>
@endsection
