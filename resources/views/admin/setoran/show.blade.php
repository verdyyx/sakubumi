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
                Nasabah: <strong style="color: var(--text-primary);">{{ $setoran->nasabah->user->name ?? '-' }}</strong>
                ({{ $setoran->nasabah->kode_nasabah ?? '-' }})
            </p>
        </div>
        <a href="{{ route('admin.setoran.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    @if ($setoran->status === \App\Models\Setoran::STATUS_DITOLAK && $setoran->alasan_penolakan)
        <div class="alert alert-danger" role="alert">
            <div><strong>Alasan Penolakan:</strong> {{ $setoran->alasan_penolakan }}</div>
        </div>
    @endif

    <div class="grid grid-3">
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Petugas Penimbang</div>
            <strong>{{ $setoran->petugas->name ?? '-' }}</strong>
            <div class="text-muted" style="font-size: 0.8rem;">{{ $setoran->ditimbang_pada?->translatedFormat('d M Y, H:i') ?? 'Belum ditimbang' }}</div>
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Divalidasi Oleh</div>
            <strong>{{ $setoran->validator->name ?? '-' }}</strong>
            <div class="text-muted" style="font-size: 0.8rem;">{{ $setoran->divalidasi_pada?->translatedFormat('d M Y, H:i') ?? '-' }}</div>
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Total Nilai</div>
            <strong class="text-accent" style="font-size: 1.25rem;">{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong>
            <div class="text-muted" style="font-size: 0.8rem;">
                Berat aktual: {{ $setoran->total_berat_aktual !== null ? \App\Support\Format::berat($setoran->total_berat_aktual) : '-' }}
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.25rem;">
    <div class="card-header">
        <h2 class="card-title">Rincian Item Sampah</h2>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Perkiraan</th>
                    <th>Berat Aktual</th>
                    <th>Harga/kg Snapshot</th>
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

@if (in_array($setoran->status, [\App\Models\Setoran::STATUS_DIAJUKAN, \App\Models\Setoran::STATUS_DITIMBANG], true))
    <div class="grid grid-2">
        @if ($setoran->status === \App\Models\Setoran::STATUS_DITIMBANG)
            <div class="card">
                <h2 class="card-title" style="margin-bottom: 0.45rem;">Validasi Setoran</h2>
                <p class="text-muted" style="margin: 0 0 1rem; font-size: 0.9rem;">
                    Setujui setoran ini untuk menambahkan saldo sebesar
                    <strong class="text-accent">{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong>
                    ke dompet nasabah.
                </p>
                <form method="POST" action="{{ route('admin.setoran.validasi', $setoran) }}" data-confirm="Validasi setoran {{ $setoran->kode_setoran }} senilai {{ \App\Support\Format::rupiah($setoran->total_nilai) }}?">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Setujui &amp; Tambah Saldo</button>
                </form>
            </div>
        @endif

        <div class="card">
            <h2 class="card-title" style="margin-bottom: 0.45rem;">Tolak Setoran</h2>
            <form method="POST" action="{{ route('admin.setoran.tolak', $setoran) }}" data-confirm="Tolak setoran {{ $setoran->kode_setoran }}?">
                @csrf
                <div class="form-group">
                    <label for="alasan_penolakan" class="form-label">Alasan Penolakan</label>
                    <textarea id="alasan_penolakan" name="alasan_penolakan" class="form-control" placeholder="Wajib diisi jika menolak setoran" required>{{ old('alasan_penolakan') }}</textarea>
                    @error('alasan_penolakan')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-danger" style="width: 100%;">Tolak Setoran</button>
            </form>
        </div>
    </div>
@endif
@endsection
