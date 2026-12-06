@extends('layouts.dashboard')

@section('judul', 'Verifikasi Pencairan Saldo')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Daftar Pengajuan Pencairan</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Verifikasi pengajuan pencairan nasabah, tandai sudah dibayar, atau tolak dengan pengembalian saldo otomatis.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.pencairan.index') }}" class="filter-bar">
        <input
            type="search"
            name="cari"
            value="{{ $cari }}"
            class="form-control"
            placeholder="Cari kode pencairan atau nama nasabah..."
            aria-label="Cari kode pencairan atau nama nasabah"
        >
        <select name="status" class="form-select" aria-label="Filter status">
            <option value="">Semua Status</option>
            <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
            <option value="dibayar" @selected($status === 'dibayar')>Dibayar</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
        </select>
        <select name="metode" class="form-select" aria-label="Filter metode">
            <option value="">Semua Metode</option>
            <option value="transfer_bank" @selected($metode === 'transfer_bank')>Transfer Bank</option>
            <option value="e_wallet" @selected($metode === 'e_wallet')>E-Wallet</option>
            <option value="tunai" @selected($metode === 'tunai')>Tunai</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Terapkan</button>
        @if ($cari !== '' || $status !== '' || $metode !== '')
            <a href="{{ route('admin.pencairan.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarPencairan->isEmpty())
        <x-empty-state judul="Belum ada pengajuan pencairan" deskripsi="Pengajuan pencairan saldo dari nasabah akan tampil di halaman ini." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nasabah</th>
                        <th>Metode &amp; Tujuan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal Ajuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarPencairan as $item)
                        <tr>
                            <td><strong>{{ $item->kode_pencairan }}</strong></td>
                            <td>
                                <div>{{ $item->nasabah->user->name ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $item->nasabah->kode_nasabah ?? '' }}</div>
                            </td>
                            <td>
                                <div>{{ $item->labelMetode() }}</div>
                                @if ($item->metode !== \App\Models\Pencairan::METODE_TUNAI)
                                    <div class="text-muted" style="font-size: 0.78rem;">{{ $item->nama_penyedia }} &middot; {{ $item->nomor_tujuan }}</div>
                                @endif
                            </td>
                            <td><strong class="text-accent">{{ \App\Support\Format::rupiah($item->jumlah) }}</strong></td>
                            <td><x-status-badge :status="$item->status" /></td>
                            <td>{{ $item->diajukan_pada?->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.pencairan.show', $item) }}" class="btn btn-primary btn-sm">Periksa</a>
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
