@extends('layouts.dashboard')

@section('judul', 'Proses Setoran ' . $setoran->kode_setoran)

@section('content')
@php
    $bisaTimbang = in_array($setoran->status, [\App\Models\Setoran::STATUS_DIAJUKAN, \App\Models\Setoran::STATUS_DITIMBANG], true);
@endphp

<div class="card" style="margin-bottom: 1.25rem;">
    <div class="card-header">
        <div>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <h2 class="card-title">{{ $setoran->kode_setoran }}</h2>
                <x-status-badge :status="$setoran->status" />
            </div>
            <p class="text-muted" style="margin: 0.35rem 0 0; font-size: 0.88rem;">
                Nasabah: <strong style="color: var(--text-primary);">{{ $setoran->nasabah->user->name ?? '-' }}</strong>
                ({{ $setoran->nasabah->kode_nasabah ?? '-' }}) &middot; Diajukan {{ $setoran->diajukan_pada?->translatedFormat('d M Y, H:i') }}
            </p>
        </div>
        <a href="{{ route('petugas.antrean') }}" class="btn btn-secondary btn-sm">Kembali ke Antrean</a>
    </div>

    @if ($setoran->catatan_nasabah)
        <div class="alert alert-warning" style="margin-bottom: 0;">
            <div><strong>Catatan Nasabah:</strong> {{ $setoran->catatan_nasabah }}</div>
        </div>
    @endif

    @if ($setoran->status === \App\Models\Setoran::STATUS_DITOLAK && $setoran->alasan_penolakan)
        <div class="alert alert-danger" style="margin-top: 1rem; margin-bottom: 0;">
            <div><strong>Alasan Penolakan:</strong> {{ $setoran->alasan_penolakan }}</div>
        </div>
    @endif
</div>

@if ($bisaTimbang)
    <div class="card" style="margin-bottom: 1.25rem;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Input Hasil Penimbangan Aktual</h2>
                <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                    Sistem mengunci harga/kg yang berlaku saat penimbangan disimpan.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('petugas.setoran.timbang', $setoran) }}" data-loading-form id="form-timbang">
            @csrf

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Perkiraan</th>
                            <th>Harga Aktif Saat Ini</th>
                            <th>Berat Aktual (kg)</th>
                            <th>Perkiraan Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($setoran->detailSetoran as $detail)
                            @php
                                $hargaSaatIni = $detail->harga_per_kg ?? ($detail->kategoriSampah->hargaAktif?->harga_per_kg ?? 0);
                                $nilaiAwalBerat = old('berat_aktual.' . $detail->id, $detail->berat_aktual ?? $detail->berat_perkiraan);
                            @endphp
                            <tr class="timbang-row" data-harga="{{ $hargaSaatIni }}">
                                <td><strong>{{ $detail->kategoriSampah->nama ?? '-' }}</strong></td>
                                <td>{{ \App\Support\Format::berat($detail->berat_perkiraan) }}</td>
                                <td>{{ \App\Support\Format::rupiah($hargaSaatIni) }}/kg</td>
                                <td style="min-width: 160px;">
                                    <input
                                        type="number"
                                        name="berat_aktual[{{ $detail->id }}]"
                                        value="{{ $nilaiAwalBerat }}"
                                        class="form-control input-berat-aktual"
                                        step="0.01"
                                        min="0.01"
                                        max="10000"
                                        required
                                    >
                                    @error('berat_aktual.' . $detail->id)
                                        <div class="form-error">{{ $message }}</div>
                                    @enderror
                                </td>
                                <td><strong class="subtotal-cell text-accent">{{ \App\Support\Format::rupiah(round((float) $nilaiAwalBerat * $hargaSaatIni)) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card" style="padding: 0.9rem 1.1rem; margin: 1rem 0; background: var(--accent-soft-bg); border-color: rgba(16, 185, 129, 0.3);">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5rem;">
                    <span style="color: var(--accent-soft);">Total Nilai Hasil Penimbangan</span>
                    <strong id="total-timbang" style="font-size: 1.25rem;">{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong>
                </div>
            </div>

            <div class="form-group">
                <label for="catatan_petugas" class="form-label">Catatan Petugas (Opsional)</label>
                <textarea id="catatan_petugas" name="catatan_petugas" class="form-control" placeholder="Kondisi sampah atau keterangan penimbangan">{{ old('catatan_petugas', $setoran->catatan_petugas) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan timbangan...">
                {{ $setoran->status === \App\Models\Setoran::STATUS_DIAJUKAN ? 'Simpan Penimbangan' : 'Perbarui Berat Aktual' }}
            </button>
        </form>
    </div>

    <div class="grid grid-2">
        @if ($setoran->status === \App\Models\Setoran::STATUS_DITIMBANG)
            <div class="card">
                <h2 class="card-title" style="margin-bottom: 0.45rem;">Validasi &amp; Tambahkan Saldo</h2>
                <p class="text-muted" style="margin: 0 0 1rem; font-size: 0.9rem;">
                    Setoran siap disetujui. Menekan tombol ini akan menambahkan
                    <strong class="text-accent">{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong>
                    ke dompet {{ $setoran->nasabah->user->name ?? 'nasabah' }}.
                </p>
                <form method="POST" action="{{ route('petugas.setoran.validasi', $setoran) }}" data-confirm="Validasi setoran {{ $setoran->kode_setoran }} dan tambahkan saldo {{ \App\Support\Format::rupiah($setoran->total_nilai) }}?">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Setujui &amp; Tambah Saldo</button>
                </form>
            </div>
        @endif

        <div class="card">
            <h2 class="card-title" style="margin-bottom: 0.45rem;">Tolak Setoran</h2>
            <p class="text-muted" style="margin: 0 0 1rem; font-size: 0.9rem;">
                Gunakan jika sampah tidak memenuhi syarat (basah, tercampur residu, atau dibatalkan di tempat).
            </p>
            <form method="POST" action="{{ route('petugas.setoran.tolak', $setoran) }}" data-confirm="Tolak setoran {{ $setoran->kode_setoran }}?">
                @csrf
                <div class="form-group">
                    <label for="alasan_penolakan" class="form-label">Alasan Penolakan</label>
                    <textarea id="alasan_penolakan" name="alasan_penolakan" class="form-control" placeholder="Tuliskan alasan penolakan yang jelas" required>{{ old('alasan_penolakan') }}</textarea>
                    @error('alasan_penolakan')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-danger" style="width: 100%;">Tolak Setoran</button>
            </form>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Ringkasan Item Setoran</h2>
            <strong class="text-accent">{{ \App\Support\Format::rupiah($setoran->total_nilai) }}</strong>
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
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const formTimbang = document.getElementById('form-timbang');
    const totalEl = document.getElementById('total-timbang');
    if (!formTimbang || !totalEl) return;

    const formatRupiah = (angka) => 'Rp' + Math.round(angka).toLocaleString('id-ID');

    const hitungTotal = () => {
        let total = 0;
        formTimbang.querySelectorAll('.timbang-row').forEach((row) => {
            const harga = Number(row.dataset.harga || 0);
            const berat = Number(row.querySelector('.input-berat-aktual')?.value || 0);
            const subtotal = berat > 0 ? Math.round(harga * berat) : 0;
            const cell = row.querySelector('.subtotal-cell');
            if (cell) cell.textContent = formatRupiah(subtotal);
            total += subtotal;
        });
        totalEl.textContent = formatRupiah(total);
    };

    formTimbang.addEventListener('input', hitungTotal);
    hitungTotal();
});
</script>
@endpush
