@extends('layouts.dashboard')

@section('judul', 'Riwayat Setoran Ditangani')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Riwayat Penimbangan &amp; Validasi Anda</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Daftar transaksi setoran yang pernah Anda timbang atau validasi.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('petugas.riwayat') }}" class="filter-bar">
        <select name="status" class="form-select" aria-label="Filter status">
            <option value="">Semua Status</option>
            <option value="ditimbang" @selected($status === 'ditimbang')>Ditimbang</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if ($status !== '')
            <a href="{{ route('petugas.riwayat') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarSetoran->isEmpty())
        <x-empty-state judul="Belum ada riwayat penimbangan" deskripsi="Setoran yang Anda timbang atau validasi akan tercatat di sini." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nasabah</th>
                        <th>Berat Aktual</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Waktu Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarSetoran as $setoran)
                        <tr>
                            <td><strong>{{ $setoran->kode_setoran }}</strong></td>
                            <td>{{ $setoran->nasabah->user->name ?? '-' }}</td>
                            <td>{{ $setoran->total_berat_aktual !== null ? \App\Support\Format::berat($setoran->total_berat_aktual) : '-' }}</td>
                            <td><strong>{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong></td>
                            <td><x-status-badge :status="$setoran->status" /></td>
                            <td>{{ $setoran->updated_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('petugas.setoran.show', $setoran) }}" class="btn btn-secondary btn-sm">Detail</a>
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
