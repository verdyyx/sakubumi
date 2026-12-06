@extends('layouts.dashboard')

@section('judul', 'Detail Pencairan ' . $pencairan->kode_pencairan)

@section('content')
<div class="card" style="max-width: 760px;">
    <div class="card-header">
        <div>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <h2 class="card-title">{{ $pencairan->kode_pencairan }}</h2>
                <x-status-badge :status="$pencairan->status" />
            </div>
            <p class="text-muted" style="margin: 0.35rem 0 0; font-size: 0.88rem;">
                Diajukan pada {{ $pencairan->diajukan_pada?->translatedFormat('d M Y, H:i') }}
            </p>
        </div>
        <a href="{{ route('nasabah.pencairan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    @if ($pencairan->status === \App\Models\Pencairan::STATUS_DITOLAK)
        <div class="alert alert-danger" role="alert">
            <div>
                <strong>Pengajuan Ditolak:</strong> {{ $pencairan->catatan_admin ?: '-' }}.
                Saldo sebesar <strong>{{ \App\Support\Format::rupiah($pencairan->jumlah) }}</strong> telah dikembalikan ke dompet Anda.
            </div>
        </div>
    @elseif ($pencairan->catatan_admin)
        <div class="alert alert-success">
            <div><strong>Catatan Admin:</strong> {{ $pencairan->catatan_admin }}</div>
        </div>
    @endif

    <div class="grid grid-2">
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Nominal Pencairan</div>
            <strong class="text-accent" style="font-size: 1.4rem;">{{ \App\Support\Format::rupiah($pencairan->jumlah) }}</strong>
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Metode</div>
            <strong>{{ $pencairan->labelMetode() }}</strong>
        </div>

        @if ($pencairan->metode !== \App\Models\Pencairan::METODE_TUNAI)
            <div>
                <div class="text-muted" style="font-size: 0.8rem;">Penyedia &amp; Nomor Tujuan</div>
                <strong>{{ $pencairan->nama_penyedia }} &middot; {{ $pencairan->nomor_tujuan }}</strong>
            </div>
            <div>
                <div class="text-muted" style="font-size: 0.8rem;">Atas Nama</div>
                <strong>{{ $pencairan->atas_nama }}</strong>
            </div>
        @endif

        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Diproses Oleh</div>
            <strong>{{ $pencairan->pemroses->name ?? 'Menunggu verifikasi admin' }}</strong>
        </div>
        <div>
            <div class="text-muted" style="font-size: 0.8rem;">Waktu Proses</div>
            <strong>{{ $pencairan->diproses_pada?->translatedFormat('d M Y, H:i') ?? '-' }}</strong>
        </div>
    </div>
</div>
@endsection
