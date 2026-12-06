@extends('layouts.dashboard')

@section('judul', 'Ajukan Pencairan Saldo')

@section('content')
<div class="card" style="max-width: 720px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Formulir Pencairan Saldo</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Saldo tersedia: <strong class="text-accent">{{ \App\Support\Format::rupiah($saldo) }}</strong>
                &middot; Minimal {{ \App\Support\Format::rupiah($minimumPencairan) }}.
            </p>
        </div>
        <a href="{{ route('nasabah.pencairan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="alert alert-warning">
        <div>
            Saat pengajuan dikirim, saldo langsung ditahan sebesar nominal pencairan. Apabila pengajuan ditolak admin, saldo otomatis dikembalikan ke dompet Anda.
        </div>
    </div>

    @if ($saldo < $minimumPencairan)
        <x-empty-state
            judul="Saldo belum mencukupi"
            deskripsi="Minimum pencairan adalah {{ \App\Support\Format::rupiah($minimumPencairan) }}. Kumpulkan setoran sampah lagi untuk menambah saldo Anda."
            aksiLabel="Ajukan Setoran"
            :aksiHref="route('nasabah.setoran.create')"
        />
    @else
        <form method="POST" action="{{ route('nasabah.pencairan.store') }}" data-loading-form>
            @csrf

            <div class="grid grid-2">
                <div class="form-group">
                    <label for="jumlah" class="form-label">Nominal Pencairan (Rp)</label>
                    <input
                        id="jumlah"
                        type="number"
                        name="jumlah"
                        value="{{ old('jumlah', $minimumPencairan) }}"
                        class="form-control"
                        min="{{ $minimumPencairan }}"
                        max="{{ $saldo }}"
                        step="1"
                        required
                    >
                    @error('jumlah')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="metode" class="form-label">Metode Pencairan</label>
                    <select id="metode" name="metode" class="form-select" required>
                        <option value="transfer_bank" @selected(old('metode', 'transfer_bank') === 'transfer_bank')>Transfer Bank</option>
                        <option value="e_wallet" @selected(old('metode') === 'e_wallet')>E-Wallet</option>
                        <option value="tunai" @selected(old('metode') === 'tunai')>Tunai di Titik Bank Sampah</option>
                    </select>
                    @error('metode')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div id="blok-tujuan-pencairan">
                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="nama_penyedia" class="form-label">Nama Bank / E-Wallet</label>
                        <input
                            id="nama_penyedia"
                            type="text"
                            name="nama_penyedia"
                            value="{{ old('nama_penyedia') }}"
                            class="form-control"
                            placeholder="Contoh: BCA, BRI, GoPay, DANA"
                        >
                        @error('nama_penyedia')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nomor_tujuan" class="form-label">Nomor Rekening / HP Tujuan</label>
                        <input
                            id="nomor_tujuan"
                            type="text"
                            name="nomor_tujuan"
                            value="{{ old('nomor_tujuan') }}"
                            class="form-control"
                            placeholder="Contoh: 1234567890 atau 0812xxx"
                        >
                        @error('nomor_tujuan')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="atas_nama" class="form-label">Atas Nama</label>
                    <input
                        id="atas_nama"
                        type="text"
                        name="atas_nama"
                        value="{{ old('atas_nama', auth()->user()->name) }}"
                        class="form-control"
                        placeholder="Nama pemilik rekening / akun"
                    >
                    @error('atas_nama')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.65rem; margin-top: 1.25rem;">
                <a href="{{ route('nasabah.pencairan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" data-loading-text="Mengirim pengajuan...">Ajukan Pencairan</button>
            </div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const metodeSelect = document.getElementById('metode');
    const blokTujuan = document.getElementById('blok-tujuan-pencairan');
    if (!metodeSelect || !blokTujuan) return;

    const inputs = blokTujuan.querySelectorAll('input');

    const perbaruiTampilanMetode = () => {
        const adalahTunai = metodeSelect.value === 'tunai';
        blokTujuan.style.display = adalahTunai ? 'none' : 'block';
        inputs.forEach((input) => {
            input.required = !adalahTunai;
        });
    };

    metodeSelect.addEventListener('change', perbaruiTampilanMetode);
    perbaruiTampilanMetode();
});
</script>
@endpush
