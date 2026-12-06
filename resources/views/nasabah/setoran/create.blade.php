@extends('layouts.dashboard')

@section('judul', 'Ajukan Setoran Sampah')

@section('content')
@php
    $oldItems = old('items', [
        ['kategori_sampah_id' => '', 'berat_perkiraan' => ''],
    ]);
@endphp

<div class="card" style="max-width: 820px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Formulir Pengajuan Setoran</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Pilih satu atau lebih jenis sampah terpilah dan perkiraan beratnya. Nilai akhir dihitung berdasarkan berat aktual saat penimbangan.
            </p>
        </div>
        <a href="{{ route('nasabah.setoran.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    @if ($daftarKategori->isEmpty())
        <x-empty-state judul="Kategori sampah belum tersedia" deskripsi="Saat ini belum ada kategori sampah aktif yang dapat disetorkan." />
    @else
        <form method="POST" action="{{ route('nasabah.setoran.store') }}" data-loading-form>
            @csrf

            @if ($errors->has('items'))
                <div class="alert alert-danger" role="alert">{{ $errors->first('items') }}</div>
            @endif

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                <span class="form-label" style="margin: 0;">Daftar Jenis Sampah</span>
                <button type="button" class="btn btn-secondary btn-sm" id="btn-tambah-baris">+ Tambah Baris</button>
            </div>

            <div id="daftar-baris-setoran" style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1rem;">
                @foreach ($oldItems as $idx => $item)
                    <div class="card setoran-row" style="padding: 1rem; background: var(--bg-input);">
                        <div class="grid grid-2" style="align-items: start;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Jenis Sampah</label>
                                <select name="items[{{ $idx }}][kategori_sampah_id]" class="form-select select-kategori" required>
                                    <option value="">-- Pilih kategori --</option>
                                    @foreach ($daftarKategori as $kat)
                                        @php $harga = $kat->hargaAktif?->harga_per_kg ?? 0; @endphp
                                        <option
                                            value="{{ $kat->id }}"
                                            data-harga="{{ $harga }}"
                                            @selected(($item['kategori_sampah_id'] ?? '') == $kat->id)
                                        >
                                            {{ $kat->nama }} ({{ \App\Support\Format::rupiah($harga) }}/kg)
                                        </option>
                                    @endforeach
                                </select>
                                @error("items.$idx.kategori_sampah_id")
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Perkiraan Berat (kg)</label>
                                <div style="display: flex; gap: 0.5rem; align-items: center;">
                                    <input
                                        type="number"
                                        name="items[{{ $idx }}][berat_perkiraan]"
                                        value="{{ $item['berat_perkiraan'] ?? '' }}"
                                        class="form-control input-berat"
                                        step="0.01"
                                        min="0.01"
                                        max="10000"
                                        placeholder="Contoh: 2.50"
                                        required
                                    >
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus-baris" aria-label="Hapus baris">Hapus</button>
                                </div>
                                @error("items.$idx.berat_perkiraan")
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card" style="padding: 0.9rem 1.1rem; margin-bottom: 1rem; background: var(--accent-soft-bg); border-color: rgba(16, 185, 129, 0.3);">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 0.9rem; color: var(--accent-soft);">Perkiraan Nilai Sementara</span>
                    <strong id="estimasi-total" style="font-size: 1.2rem; color: var(--text-primary);">Rp0</strong>
                </div>
            </div>

            <div class="form-group">
                <label for="catatan_nasabah" class="form-label">Catatan untuk Petugas (Opsional)</label>
                <textarea id="catatan_nasabah" name="catatan_nasabah" class="form-control" placeholder="Contoh: Botol sudah dicuci dan kardus diikat rapi.">{{ old('catatan_nasabah') }}</textarea>
                @error('catatan_nasabah')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.65rem;">
                <a href="{{ route('nasabah.setoran.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" data-loading-text="Mengajukan setoran...">Ajukan Setoran</button>
            </div>
        </form>

        <template id="template-baris-setoran">
            <div class="card setoran-row" style="padding: 1rem; background: var(--bg-input);">
                <div class="grid grid-2" style="align-items: start;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Jenis Sampah</label>
                        <select name="items[__INDEX__][kategori_sampah_id]" class="form-select select-kategori" required>
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($daftarKategori as $kat)
                                @php $harga = $kat->hargaAktif?->harga_per_kg ?? 0; @endphp
                                <option value="{{ $kat->id }}" data-harga="{{ $harga }}">
                                    {{ $kat->nama }} ({{ \App\Support\Format::rupiah($harga) }}/kg)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Perkiraan Berat (kg)</label>
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            <input
                                type="number"
                                name="items[__INDEX__][berat_perkiraan]"
                                class="form-control input-berat"
                                step="0.01"
                                min="0.01"
                                max="10000"
                                placeholder="Contoh: 2.50"
                                required
                            >
                            <button type="button" class="btn btn-danger btn-sm btn-hapus-baris" aria-label="Hapus baris">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('daftar-baris-setoran');
    const template = document.getElementById('template-baris-setoran');
    const tambahBtn = document.getElementById('btn-tambah-baris');
    const estimasiEl = document.getElementById('estimasi-total');

    if (!container || !template || !tambahBtn) return;

    let nextIndex = container.querySelectorAll('.setoran-row').length;

    const formatRupiah = (angka) => 'Rp' + Math.round(angka).toLocaleString('id-ID');

    const hitungEstimasi = () => {
        let total = 0;
        const rows = container.querySelectorAll('.setoran-row');
        rows.forEach((row) => {
            const select = row.querySelector('.select-kategori');
            const beratInput = row.querySelector('.input-berat');
            const selected = select?.options[select.selectedIndex];
            const harga = Number(selected?.dataset.harga || 0);
            const berat = Number(beratInput?.value || 0);
            if (harga > 0 && berat > 0) {
                total += Math.round(harga * berat);
            }
            const hapusBtn = row.querySelector('.btn-hapus-baris');
            if (hapusBtn) {
                hapusBtn.disabled = rows.length <= 1;
            }
        });
        if (estimasiEl) estimasiEl.textContent = formatRupiah(total);
    };

    tambahBtn.addEventListener('click', () => {
        const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        container.insertAdjacentHTML('beforeend', html);
        hitungEstimasi();
    });

    container.addEventListener('click', (event) => {
        const btn = event.target.closest('.btn-hapus-baris');
        if (!btn) return;
        const rows = container.querySelectorAll('.setoran-row');
        if (rows.length <= 1) return;
        btn.closest('.setoran-row')?.remove();
        hitungEstimasi();
    });

    container.addEventListener('input', hitungEstimasi);
    container.addEventListener('change', hitungEstimasi);
    hitungEstimasi();
});
</script>
@endpush
