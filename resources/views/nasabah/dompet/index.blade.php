@extends('layouts.dashboard')

@section('judul', 'Dompet & Riwayat Saldo')

@section('content')
<div class="card" style="margin-bottom: 1.25rem; background: linear-gradient(135deg, var(--bg-surface-elevated), var(--bg-surface));">
    <div class="card-header" style="margin-bottom: 0;">
        <div>
            <div class="text-muted" style="font-size: 0.86rem;">Saldo Dompet Digital ({{ $nasabah->kode_nasabah }})</div>
            <div style="font-size: clamp(1.7rem, 4vw, 2.3rem); font-weight: 700; color: var(--accent-soft); margin-top: 0.25rem;">
                {{ \App\Support\Format::rupiah($dompet->saldo) }}
            </div>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="{{ route('nasabah.pencairan.index') }}" class="btn btn-secondary btn-sm">Status Pencairan</a>
            <a href="{{ route('nasabah.pencairan.create') }}" class="btn btn-primary btn-sm">Ajukan Pencairan</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Buku Besar Transaksi Saldo</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Setiap perubahan saldo tercatat permanen dan tidak dapat diubah.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('nasabah.dompet.index') }}" class="filter-bar">
        <select name="jenis" class="form-select" aria-label="Filter jenis transaksi">
            <option value="">Semua Jenis</option>
            <option value="setoran" @selected($jenis === 'setoran')>Setoran</option>
            <option value="pencairan" @selected($jenis === 'pencairan')>Pencairan</option>
            <option value="pengembalian" @selected($jenis === 'pengembalian')>Pengembalian</option>
            <option value="penyesuaian" @selected($jenis === 'penyesuaian')>Penyesuaian</option>
        </select>
        <input type="date" name="dari" value="{{ $dari }}" class="form-control" aria-label="Dari tanggal">
        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control" aria-label="Sampai tanggal">
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if ($jenis !== '' || $dari !== '' || $sampai !== '')
            <a href="{{ route('nasabah.dompet.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($riwayatTransaksi->isEmpty())
        <x-empty-state judul="Belum ada mutasi saldo" deskripsi="Mutasi saldo akan muncul setelah setoran Anda divalidasi atau pencairan diajukan." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                        <th>Saldo Sebelum</th>
                        <th>Saldo Sesudah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayatTransaksi as $trx)
                        @php
                            $keluar = $trx->jenis === \App\Models\TransaksiSaldo::JENIS_PENCAIRAN;
                        @endphp
                        <tr>
                            <td>{{ $trx->created_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                @if ($trx->jenis === 'setoran')
                                    <span class="badge badge-success">Setoran</span>
                                @elseif ($trx->jenis === 'pencairan')
                                    <span class="badge badge-warning">Pencairan</span>
                                @elseif ($trx->jenis === 'pengembalian')
                                    <span class="badge badge-info">Pengembalian</span>
                                @else
                                    <span class="badge badge-neutral">Penyesuaian</span>
                                @endif
                            </td>
                            <td>{{ $trx->keterangan }}</td>
                            <td>
                                <strong style="color: {{ $keluar ? 'var(--status-danger)' : 'var(--accent-soft)' }};">
                                    {{ $keluar ? '-' : '+' }}{{ \App\Support\Format::rupiah($trx->jumlah) }}
                                </strong>
                            </td>
                            <td class="text-muted">{{ \App\Support\Format::rupiah($trx->saldo_sebelum) }}</td>
                            <td><strong>{{ \App\Support\Format::rupiah($trx->saldo_sesudah) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $riwayatTransaksi->links('components.pagination') }}
    @endif
</div>
@endsection
