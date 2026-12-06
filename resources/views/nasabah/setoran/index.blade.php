@extends('layouts.dashboard')

@section('judul', 'Riwayat Setoran Saya')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Daftar Setoran Sampah</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Pantau proses penimbangan dan validasi setoran sampah Anda.
            </p>
        </div>
        <a href="{{ route('nasabah.setoran.create') }}" class="btn btn-primary btn-sm">+ Ajukan Setoran</a>
    </div>

    <form method="GET" action="{{ route('nasabah.setoran.index') }}" class="filter-bar">
        <input
            type="search"
            name="cari"
            value="{{ $cari }}"
            class="form-control"
            placeholder="Cari kode setoran..."
            aria-label="Cari kode setoran"
        >
        <select name="status" class="form-select" aria-label="Filter status setoran">
            <option value="">Semua Status</option>
            <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
            <option value="ditimbang" @selected($status === 'ditimbang')>Ditimbang</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Terapkan</button>
        @if ($cari !== '' || $status !== '')
            <a href="{{ route('nasabah.setoran.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarSetoran->isEmpty())
        <x-empty-state
            judul="Belum ada data setoran"
            deskripsi="Ajukan setoran sampah terpilah pertama Anda untuk mulai mengisi saldo dompet."
            aksiLabel="Ajukan Setoran Sekarang"
            :aksiHref="route('nasabah.setoran.create')"
        />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Setoran</th>
                        <th>Tanggal Ajuan</th>
                        <th>Jenis Sampah</th>
                        <th>Berat Aktual</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarSetoran as $setoran)
                        <tr>
                            <td><strong>{{ $setoran->kode_setoran }}</strong></td>
                            <td>{{ $setoran->diajukan_pada?->translatedFormat('d M Y, H:i') }}</td>
                            <td>{{ $setoran->detailSetoran->pluck('kategoriSampah.nama')->filter()->implode(', ') }}</td>
                            <td>{{ $setoran->total_berat_aktual !== null ? \App\Support\Format::berat($setoran->total_berat_aktual) : '-' }}</td>
                            <td><strong>{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong></td>
                            <td><x-status-badge :status="$setoran->status" /></td>
                            <td>
                                <a href="{{ route('nasabah.setoran.show', $setoran) }}" class="btn btn-secondary btn-sm">Detail</a>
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
