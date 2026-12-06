@extends('layouts.dashboard')

@section('judul', 'Detail Setoran ' . $setoran->kode_setoran)

@section('content')
<div class="card" style="margin-bottom: 1.25rem;">
    <div class="card-header">
        <div>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <h2 class="card-title">{{ $setoran->kode_setoran }}</h2>
                <x-status-badge :status="$setoran->status" />
            </div>
            <p class="text-muted" style="margin: 0.35rem 0 0; font-size: 0.88rem;">
                Diajukan pada {{ $setoran->diajukan_pada?->translatedFormat('d M Y, H:i') }}
            </p>
        </div>

        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="{{ route('nasabah.setoran.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            @if ($setoran->status === \App\Models\Setoran::STATUS_DIAJUKAN)
                <form method="POST" action="{{ route('nasabah.setoran.batalkan', $setoran) }}" data-confirm="Batalkan pengajuan setoran {{ $setoran->kode_setoran }}?">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Batalkan Setoran</button>
                </form>
            @endif
        </div>
    </div>

    @if ($setoran->status === \App\Models\Setoran::STATUS_DITOLAK && $setoran->alasan_penolakan)
        <div class="alert alert-danger" role="alert">
            <div>
                <strong>Alasan Penolakan:</strong> {{ $setoran->alasan_penolakan }}
            </div>
        </div>
    @endif

    <div class="grid grid-3">
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Petugas Penimbang</div>
            <strong>{{ $setoran->petugas->name ?? 'Menunggu petugas' }}</strong>
            @if ($setoran->ditimbang_pada)
                <div class="text-muted" style="font-size: 0.8rem;">{{ $setoran->ditimbang_pada->translatedFormat('d M Y, H:i') }}</div>
            @endif
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Total Berat Aktual</div>
            <strong>{{ $setoran->total_berat_aktual !== null ? \App\Support\Format::berat($setoran->total_berat_aktual) : 'Belum ditimbang' }}</strong>
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Total Nilai</div>
            <strong class="text-accent" style="font-size: 1.2rem;">{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong>
        </div>
    </div>

    @if ($setoran->catatan_nasabah || $setoran->catatan_petugas)
        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle);" class="grid grid-2">
            <div>
                <div class="text-muted" style="font-size: 0.8rem;">Catatan Anda</div>
                <div>{{ $setoran->catatan_nasabah ?: '-' }}</div>
            </div>
            <div>
                <div class="text-muted" style="font-size: 0.8rem;">Catatan Petugas</div>
                <div>{{ $setoran->catatan_petugas ?: '-' }}</div>
            </div>
        </div>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Rincian Item Sampah</h2>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kategori Sampah</th>
                    <th>Berat Perkiraan</th>
                    <th>Berat Aktual</th>
                    <th>Harga/kg (Snapshot)</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($setoran->detailSetoran as $detail)
                    <tr>
                        <td><strong>{{ $detail->kategoriSampah->nama ?? '-' }}</strong></td>
                        <td>{{ \App\Support\Format::berat($detail->berat_perkiraan) }}</td>
                        <td>{{ $detail->berat_aktual !== null ? \App\Support\Format::berat($detail->berat_aktual) : '-' }}</td>
                        <td>{{ $detail->harga_per_kg !== null ? \App\Support\Format::rupiah($detail->harga_per_kg) : '-' }}</td>
                        <td><strong>{{ $detail->subtotal !== null ? \App\Support\Format::rupiah($detail->subtotal) : '-' }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
