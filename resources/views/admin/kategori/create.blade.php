@extends('layouts.dashboard')

@section('judul', 'Tambah Kategori Sampah')

@section('content')
<div class="card" style="max-width: 720px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Kategori Sampah Baru</h2>
            <p class="text-muted" style="margin: 0.25rem 0 0; font-size: 0.88rem;">
                Isi detail kategori dan harga beli awal per kilogram.
            </p>
        </div>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.kategori.store') }}" enctype="multipart/form-data" data-loading-form>
        @csrf

        <div class="form-group">
            <label for="nama" class="form-label">Nama Kategori</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Contoh: Plastik PET" required autofocus>
            @error('nama')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi" class="form-label">Deskripsi &amp; Syarat Pemilahan</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Jelaskan jenis sampah yang diterima dan kondisinya">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label for="harga_per_kg" class="form-label">Harga Awal per Kg (Rp)</label>
                <input id="harga_per_kg" type="number" name="harga_per_kg" value="{{ old('harga_per_kg') }}" class="form-control" min="0" step="1" placeholder="3000" required>
                @error('harga_per_kg')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="berlaku_mulai" class="form-label">Berlaku Mulai (Opsional)</label>
                <input id="berlaku_mulai" type="datetime-local" name="berlaku_mulai" value="{{ old('berlaku_mulai') }}" class="form-control">
                <div class="text-muted" style="font-size: 0.78rem; margin-top: 0.25rem;">Kosongkan agar langsung berlaku saat ini.</div>
                @error('berlaku_mulai')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="gambar" class="form-label">Gambar Kategori (Opsional)</label>
            <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control">
            <div class="text-muted" style="font-size: 0.78rem; margin-top: 0.25rem;">
                Format: JPG, JPEG, PNG, atau WEBP (maks 5 MB). Gambar otomatis diperkecil maksimal 1200 px.
            </div>
            @error('gambar')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-check">
                <input type="hidden" name="is_aktif" value="0">
                <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', '1') == '1' ? 'checked' : '' }}>
                <span>Aktifkan kategori ini di katalog dan form setoran</span>
            </label>
        </div>

        <div style="display: flex; gap: 0.65rem; justify-content: flex-end; margin-top: 1.25rem;">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Kategori</button>
        </div>
    </form>
</div>
@endsection
