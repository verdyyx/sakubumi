@extends('layouts.dashboard')

@section('judul', 'Kategori Sampah & Harga')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Daftar Kategori Sampah</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Kelola jenis sampah yang diterima dan riwayat harga beli per kilogram.
            </p>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">
            + Tambah Kategori
        </a>
    </div>

    <form method="GET" action="{{ route('admin.kategori.index') }}" class="filter-bar">
        <input
            type="search"
            name="cari"
            value="{{ $cari }}"
            class="form-control"
            placeholder="Cari nama kategori..."
            aria-label="Cari nama kategori"
        >
        <select name="status" class="form-select" aria-label="Filter status kategori">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Terapkan</button>
        @if ($cari !== '' || $status !== '')
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarKategori->isEmpty())
        <x-empty-state
            judul="Belum ada kategori sampah"
            deskripsi="Tambahkan kategori sampah pertama atau ubah filter pencarian Anda."
            aksiLabel="Tambah Kategori"
            :aksiHref="route('admin.kategori.create')"
        />
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Harga Aktif</th>
                        <th>Berlaku Sejak</th>
                        <th>Riwayat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarKategori as $kategori)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <span class="thumb-mini">
                                        @if ($kategori->gambar)
                                            <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="{{ $kategori->nama }}">
                                        @else
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                                            </svg>
                                        @endif
                                    </span>
                                    <div>
                                        <strong>{{ $kategori->nama }}</strong>
                                        <div class="text-muted" style="font-size: 0.8rem;">{{ \Illuminate\Support\Str::limit($kategori->deskripsi, 55) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($kategori->hargaAktif)
                                    <strong class="text-accent">{{ \App\Support\Format::rupiah($kategori->hargaAktif->harga_per_kg) }}/kg</strong>
                                @else
                                    <span class="text-muted">Belum ada</span>
                                @endif
                            </td>
                            <td>
                                {{ $kategori->hargaAktif?->berlaku_mulai?->translatedFormat('d M Y H:i') ?? '-' }}
                            </td>
                            <td>{{ $kategori->harga_sampah_count }} versi</td>
                            <td>
                                @if ($kategori->is_aktif)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                                    <a href="{{ route('admin.kategori.show', $kategori) }}" class="btn btn-primary btn-sm">Harga &amp; Detail</a>
                                    <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}" data-confirm="Hapus kategori '{{ $kategori->nama }}'? Kategori yang sudah punya transaksi tidak dapat dihapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $daftarKategori->links('components.pagination') }}
    @endif
</div>
@endsection
