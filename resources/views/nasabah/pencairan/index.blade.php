@extends('layouts.dashboard')

@section('judul', 'Pencairan Saldo')

@section('content')
<div class="card" style="margin-bottom: 1.25rem; background: linear-gradient(135deg, var(--bg-surface-elevated), var(--bg-surface));">
    <div class="card-header" style="margin-bottom: 0;">
        <div>
            <div class="text-muted" style="font-size: 0.86rem;">Saldo Tersedia untuk Dicairkan</div>
            <div style="font-size: clamp(1.6rem, 4vw, 2.2rem); font-weight: 700; color: var(--accent-soft); margin-top: 0.25rem;">
                {{ \App\Support\Format::rupiah($saldo) }}
            </div>
            <div class="text-muted" style="font-size: 0.82rem; margin-top: 0.25rem;">
                Minimum pencairan: {{ \App\Support\Format::rupiah($minimumPencairan) }}
            </div>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="{{ route('nasabah.dompet.index') }}" class="btn btn-secondary btn-sm">Lihat Buku Besar</a>
            <a href="{{ route('nasabah.pencairan.create') }}" class="btn btn-primary btn-sm">+ Ajukan Pencairan</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Riwayat Pengajuan Pencairan</h2>
    </div>

    <form method="GET" action="{{ route('nasabah.pencairan.index') }}" class="filter-bar">
        <select name="status" class="form-select" aria-label="Filter status pencairan">
            <option value="">Semua Status</option>
            <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
            <option value="dibayar" @selected($status === 'dibayar')>Dibayar</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if ($status !== '')
            <a href="{{ route('nasabah.pencairan.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarPencairan->isEmpty())
        <x-empty-state
            judul="Belum ada pengajuan pencairan"
            deskripsi="Saldo tabungan sampah Anda dapat dicairkan melalui transfer bank, e-wallet, atau tunai."
            aksiLabel="Ajukan Pencairan"
            :aksiHref="route('nasabah.pencairan.create')"
        />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal Ajuan</th>
                        <th>Metode</th>
                        <th>Tujuan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarPencairan as $item)
                        <tr>
                            <td><strong>{{ $item->kode_pencairan }}</strong></td>
                            <td>{{ $item->diajukan_pada?->translatedFormat('d M Y, H:i') }}</td>
                            <td>{{ $item->labelMetode() }}</td>
                            <td>
                                @if ($item->metode === \App\Models\Pencairan::METODE_TUNAI)
                                    <span class="text-muted">Ambil Tunai</span>
                                @else
                                    <div>{{ $item->nama_penyedia }} &middot; {{ $item->nomor_tujuan }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">a.n. {{ $item->atas_nama }}</div>
                                @endif
                            </td>
                            <td><strong>{{ \App\Support\Format::rupiah($item->jumlah) }}</strong></td>
                            <td><x-status-badge :status="$item->status" /></td>
                            <td>
                                <a href="{{ route('nasabah.pencairan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $daftarPencairan->links('components.pagination') }}
    @endif
</div>
@endsection
