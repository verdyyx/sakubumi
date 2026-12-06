@extends('layouts.dashboard')

@section('judul', 'Proses Pencairan ' . $pencairan->kode_pencairan)

@section('content')
@php
    $bisaDiproses = in_array($pencairan->status, [\App\Models\Pencairan::STATUS_DIAJUKAN, \App\Models\Pencairan::STATUS_DISETUJUI], true);
@endphp

<div class="card" style="margin-bottom: 1.25rem;">
    <div class="card-header">
        <div>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <h2 class="card-title">{{ $pencairan->kode_pencairan }}</h2>
                <x-status-badge :status="$pencairan->status" />
            </div>
            <p class="text-muted" style="margin: 0.35rem 0 0; font-size: 0.88rem;">
                Nasabah: <strong style="color: var(--text-primary);">{{ $pencairan->nasabah->user->name ?? '-' }}</strong>
                ({{ $pencairan->nasabah->kode_nasabah ?? '-' }}) &middot; Diajukan {{ $pencairan->diajukan_pada?->translatedFormat('d M Y, H:i') }}
            </p>
        </div>
        <a href="{{ route('admin.pencairan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="grid grid-3">
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Nominal Pencairan</div>
            <strong class="text-accent" style="font-size: 1.4rem;">{{ \App\Support\Format::rupiah($pencairan->jumlah) }}</strong>
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Metode &amp; Rekening Tujuan</div>
            <strong>{{ $pencairan->labelMetode() }}</strong>
            @if ($pencairan->metode !== \App\Models\Pencairan::METODE_TUNAI)
                <div class="text-muted" style="font-size: 0.85rem;">
                    {{ $pencairan->nama_penyedia }} &middot; {{ $pencairan->nomor_tujuan }} (a.n. {{ $pencairan->atas_nama }})
                </div>
            @endif
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Saldo Tersisa Nasabah Saat Ini</div>
            <strong>{{ \App\Support\Format::rupiah($pencairan->nasabah->dompet->saldo ?? 0) }}</strong>
            <div class="text-muted" style="font-size: 0.78rem;">Nominal pencairan sudah ditahan sejak diajukan.</div>
        </div>
    </div>

    @if ($pencairan->diproses_oleh)
        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle);" class="grid grid-2">
            <div>
                <div class="text-muted" style="font-size: 0.8rem;">Diproses Oleh</div>
                <strong>{{ $pencairan->pemroses->name ?? '-' }}</strong>
                <div class="text-muted" style="font-size: 0.8rem;">{{ $pencairan->diproses_pada?->translatedFormat('d M Y, H:i') ?? '-' }}</div>
            </div>
            <div>
                <div class="text-muted" style="font-size: 0.8rem;">Catatan Admin</div>
                <div>{{ $pencairan->catatan_admin ?: '-' }}</div>
            </div>
        </div>
    @endif
</div>

@if ($bisaDiproses)
    <div class="grid grid-2">
        <div class="card">
            <h2 class="card-title" style="margin-bottom: 0.45rem;">Persetujuan &amp; Pembayaran</h2>
            <p class="text-muted" style="margin: 0 0 1rem; font-size: 0.9rem;">
                Anda dapat menyetujui pengajuan terlebih dahulu atau langsung menandai sudah dibayar setelah transfer/penyerahan tunai selesai.
            </p>

            @if ($pencairan->status === \App\Models\Pencairan::STATUS_DIAJUKAN)
                <form method="POST" action="{{ route('admin.pencairan.setujui', $pencairan) }}" style="margin-bottom: 1rem;" data-loading-form>
                    @csrf
                    <div class="form-group">
                        <label for="catatan_setujui" class="form-label">Catatan Persetujuan (Opsional)</label>
                        <input id="catatan_setujui" type="text" name="catatan_admin" class="form-control" placeholder="Contoh: Masuk antrean transfer hari ini">
                    </div>
                    <button type="submit" class="btn btn-secondary" style="width: 100%;" data-loading-text="Menyetujui...">
                        Setujui Pengajuan
                    </button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.pencairan.bayar', $pencairan) }}" data-confirm="Tandai pencairan {{ $pencairan->kode_pencairan }} sebesar {{ \App\Support\Format::rupiah($pencairan->jumlah) }} sudah dibayar?">
                @csrf
                <div class="form-group">
                    <label for="catatan_bayar" class="form-label">Catatan Pembayaran (Opsional)</label>
                    <input id="catatan_bayar" type="text" name="catatan_admin" class="form-control" placeholder="Contoh: Bukti transfer / referensi kas">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Tandai Sudah Dibayar
                </button>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title" style="margin-bottom: 0.45rem;">Tolak &amp; Kembalikan Saldo</h2>
            <p class="text-muted" style="margin: 0 0 1rem; font-size: 0.9rem;">
                Jika ditolak, saldo sebesar <strong class="text-accent">{{ \App\Support\Format::rupiah($pencairan->jumlah) }}</strong>
                akan otomatis dikembalikan ke dompet nasabah.
            </p>

            <form method="POST" action="{{ route('admin.pencairan.tolak', $pencairan) }}" data-confirm="Tolak pencairan {{ $pencairan->kode_pencairan }} dan kembalikan saldo ke nasabah?">
                @csrf
                <div class="form-group">
                    <label for="catatan_admin" class="form-label">Alasan Penolakan</label>
                    <textarea id="catatan_admin" name="catatan_admin" class="form-control" placeholder="Contoh: Nomor rekening tujuan tidak valid" required>{{ old('catatan_admin') }}</textarea>
                    @error('catatan_admin')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-danger" style="width: 100%;">
                    Tolak &amp; Kembalikan Saldo
                </button>
            </form>
        </div>
    </div>
@endif
@endsection
