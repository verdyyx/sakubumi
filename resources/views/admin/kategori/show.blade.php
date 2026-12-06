@extends('layouts.dashboard')

@section('judul', 'Detail & Riwayat Harga: ' . $kategori->nama)

@section('content')
<div class="grid grid-2" style="margin-bottom: 1.25rem;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ $kategori->nama }}</h2>
            <div style="display: flex; gap: 0.45rem;">
                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-secondary btn-sm">Ubah Kategori</a>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary btn-sm">Semua Kategori</a>
            </div>
        </div>

        @if ($kategori->gambar)
            <div class="katalog-thumb">
                <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="Gambar {{ $kategori->nama }}">
            </div>
        @endif

        <p class="text-muted" style="margin: 0 0 1rem;">
            {{ $kategori->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}
        </p>

        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
            <div>
                <div class="text-muted" style="font-size: 0.8rem;">Harga Aktif Saat Ini</div>
                <strong class="text-accent" style="font-size: 1.35rem;">
                    {{ $kategori->hargaAktif ? \App\Support\Format::rupiah($kategori->hargaAktif->harga_per_kg) . '/kg' : 'Belum diatur' }}
                </strong>
            </div>
            <div>
                @if ($kategori->is_aktif)
                    <span class="badge badge-success">Aktif</span>
                @else
                    <span class="badge badge-neutral">Nonaktif</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Tetapkan Harga Baru</h2>
                <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.86rem;">
                    Membuat baris riwayat baru tanpa mengubah nilai transaksi setoran lama.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.kategori.harga.store', $kategori) }}" data-loading-form>
            @csrf

            <div class="form-group">
                <label for="harga_per_kg" class="form-label">Harga Baru per Kg (Rp)</label>
                <input
                    id="harga_per_kg"
                    type="number"
                    name="harga_per_kg"
                    value="{{ old('harga_per_kg', $kategori->hargaAktif?->harga_per_kg) }}"
                    class="form-control"
                    min="0"
                    step="1"
                    required
                >
                @error('harga_per_kg')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="berlaku_mulai" class="form-label">Berlaku Mulai (Opsional)</label>
                <input
                    id="berlaku_mulai"
                    type="datetime-local"
                    name="berlaku_mulai"
                    value="{{ old('berlaku_mulai') }}"
                    class="form-control"
                >
                <div class="text-muted" style="font-size: 0.78rem; margin-top: 0.25rem;">
                    Kosongkan untuk langsung berlaku sekarang, atau pilih waktu di masa depan untuk menjadwalkan harga.
                </div>
                @error('berlaku_mulai')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;" data-loading-text="Menyimpan harga...">
                Simpan Harga Baru
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Riwayat Perubahan Harga</h2>
    </div>

    @if ($riwayatHarga->isEmpty())
        <x-empty-state judul="Belum ada riwayat harga" deskripsi="Tetapkan harga pertama menggunakan formulir di atas." />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Harga per Kg</th>
                        <th>Berlaku Mulai</th>
                        <th>Status</th>
                        <th>Ditetapkan Oleh</th>
                        <th>Dicatat Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayatHarga as $item)
                        @php
                            $adalahAktif = $kategori->hargaAktif && $kategori->hargaAktif->id === $item->id;
                            $terjadwal = $item->berlaku_mulai->isFuture();
                        @endphp
                        <tr>
                            <td><strong>{{ \App\Support\Format::rupiah($item->harga_per_kg) }}/kg</strong></td>
                            <td>{{ $item->berlaku_mulai->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                @if ($adalahAktif)
                                    <span class="badge badge-success">Harga Aktif</span>
                                @elseif ($terjadwal)
                                    <span class="badge badge-info">Terjadwal</span>
                                @else
                                    <span class="badge badge-neutral">Riwayat Lama</span>
                                @endif
                            </td>
                            <td>{{ $item->pembuat->name ?? '-' }}</td>
                            <td class="text-muted">{{ $item->created_at?->translatedFormat('d M Y, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $riwayatHarga->links('components.pagination') }}
    @endif
</div>
@endsection
