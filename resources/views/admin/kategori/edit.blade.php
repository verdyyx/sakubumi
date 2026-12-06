@extends('layouts.dashboard')

@section('judul', 'Ubah Kategori: ' . $kategori->nama)

@section('content')
<div class="card" style="max-width: 720px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Ubah Data Kategori</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Untuk mengubah harga, gunakan menu <strong>Harga &amp; Detail</strong> agar riwayat harga tetap terjaga.
            </p>
        </div>
        <a href="{{ route('admin.kategori.show', $kategori) }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" enctype="multipart/form-data" data-loading-form>
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama" class="form-label">Nama Kategori</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $kategori->nama) }}" class="form-control" required>
            @error('nama')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi" class="form-label">Deskripsi &amp; Syarat Pemilahan</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        @if ($kategori->gambar)
            <div class="form-group">
                <div class="form-label">Gambar Saat Ini</div>
                <div class="katalog-thumb" style="max-width: 280px; margin-bottom: 0.65rem;">
                    <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="Gambar {{ $kategori->nama }}">
                </div>
                <label class="form-check">
                    <input type="checkbox" name="hapus_gambar" value="1">
                    <span>Hapus gambar saat ini</span>
                </label>
            </div>
        @endif

        <div class="form-group">
            <label for="gambar" class="form-label">{{ $kategori->gambar ? 'Ganti Gambar (Opsional)' : 'Unggah Gambar (Opsional)' }}</label>
            <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control">
            <div class="text-muted" style="font-size: 0.78rem; margin-top: 0.25rem;">
                Format: JPG, JPEG, PNG, atau WEBP (maks 5 MB). Otomatis diperkecil maks 1200 px.
            </div>
            @error('gambar')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-check">
                <input type="hidden" name="is_aktif" value="0">
                <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', $kategori->is_aktif ? '1' : '0') == '1' ? 'checked' : '' }}>
                <span>Kategori aktif</span>
            </label>
        </div>

        <div style="display: flex; gap: 0.65rem; justify-content: flex-end; margin-top: 1.25rem;">
            <a href="{{ route('admin.kategori.show', $kategori) }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
