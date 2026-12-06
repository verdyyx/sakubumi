@extends('layouts.dashboard')

@section('judul', 'Kelola Transaksi Setoran')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Seluruh Transaksi Setoran</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Pantau semua setoran dari pengajuan hingga validasi akhir.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.setoran.index') }}" class="filter-bar">
        <input
            type="search"
            name="cari"
            value="{{ $cari }}"
            class="form-control"
            placeholder="Cari kode setoran atau nama nasabah..."
            aria-label="Cari kode setoran atau nama nasabah"
        >
        <select name="status" class="form-select" aria-label="Filter status">
            <option value="">Semua Status</option>
            <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
            <option value="ditimbang" @selected($status === 'ditimbang')>Ditimbang</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
        </select>
        <input type="date" name="dari" value="{{ $dari }}" class="form-control" aria-label="Dari tanggal">
        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control" aria-label="Sampai tanggal">
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if ($cari !== '' || $status !== '' || $dari !== '' || $sampai !== '')
            <a href="{{ route('admin.setoran.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarSetoran->isEmpty())
        <x-empty-state judul="Tidak ada transaksi setoran" deskripsi="Belum ada transaksi setoran yang sesuai dengan filter." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nasabah</th>
                        <th>Petugas</th>
                        <th>Berat Aktual</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Tanggal Ajuan</th>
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
                            <td>{{ $setoran->petugas->name ?? '-' }}</td>
                            <td>{{ $setoran->total_berat_aktual !== null ? \App\Support\Format::berat($setoran->total_berat_aktual) : '-' }}</td>
                            <td><strong>{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong></td>
                            <td><x-status-badge :status="$setoran->status" /></td>
                            <td>{{ $setoran->diajukan_pada?->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.setoran.show', $setoran) }}" class="btn btn-secondary btn-sm">Detail</a>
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
