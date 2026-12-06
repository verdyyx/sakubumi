@extends('layouts.publik')

@section('judul', 'Katalog Harga Sampah — SAKUBUMI')

@section('content')
<section class="container section">
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <span class="hero-badge">Nilai Beli Terkini</span>
            <h1 class="section-heading" style="font-size: clamp(1.5rem, 3vw, 2.1rem);">Katalog Jenis &amp; Harga Sampah</h1>
            <p class="section-subheading" style="margin-bottom: 0;">
                Daftar kategori sampah aktif beserta harga beli per kilogram dan tanggal pembaruan terakhir.
            </p>
        </div>

        @guest
            <a href="{{ route('daftar.form') }}" class="btn btn-primary btn-sm">Daftar untuk Menyetor</a>
        @endguest
    </div>

    <form method="GET" action="{{ route('katalog.index') }}" class="filter-bar">
        <label for="cari" class="sr-only" style="position: absolute; width: 1px; height: 1px; overflow: hidden;">Cari jenis sampah</label>
        <input
            id="cari"
            type="search"
            name="cari"
            value="{{ $cari }}"
            class="form-control"
            placeholder="Cari plastik, kardus, logam..."
        >
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('katalog.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if ($daftarKategori->isEmpty())
        <x-empty-state
            judul="Kategori sampah tidak ditemukan"
            deskripsi="{{ $cari !== '' ? 'Tidak ada kategori yang cocok dengan kata kunci \"' . $cari . '\".' : 'Belum ada kategori sampah aktif saat ini.' }}"
            :aksiLabel="$cari !== '' ? 'Lihat Semua Katalog' : null"
            :aksiHref="$cari !== '' ? route('katalog.index') : null"
        />
    @else
        <div class="grid grid-3">
            @foreach ($daftarKategori as $kategori)
                <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="katalog-thumb">
                            @if ($kategori->gambar)
                                <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="Gambar {{ $kategori->nama }}">
                            @else
                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M7 19H4.815a1.83 1.83 0 0 1-1.57-.881 1.785 1.785 0 0 1-.004-1.784L7.196 9.5"/>
                                    <path d="M11 19h8.203a1.83 1.83 0 0 0 1.556-.89 1.784 1.784 0 0 0 0-1.775l-1.226-2.12"/>
                                    <path d="m14 16-3 3 3 3"/>
                                    <path d="M8.293 13.596 7.196 9.5 3.1 10.598"/>
                                    <path d="m9.344 5.811 1.093-1.892A1.83 1.83 0 0 1 11.985 3a1.784 1.784 0 0 1 1.546.888l3.943 6.843"/>
                                    <path d="m13.378 9.633 4.096 1.098 1.097-4.096"/>
                                </svg>
                            @endif
                        </div>

                        <div class="card-header" style="margin-bottom: 0.5rem;">
                            <h2 class="card-title">{{ $kategori->nama }}</h2>
                            <span class="badge badge-success">
                                {{ $kategori->hargaAktif ? \App\Support\Format::rupiah($kategori->hargaAktif->harga_per_kg) . '/kg' : 'Belum diatur' }}
                            </span>
                        </div>

                        <p class="text-muted" style="margin: 0 0 1rem; font-size: 0.92rem;">
                            {{ $kategori->deskripsi ?: 'Sampah terpilah bersih dan kering siap timbang.' }}
                        </p>
                    </div>

                    <div style="padding-top: 0.75rem; border-top: 1px solid var(--border-subtle); font-size: 0.82rem;" class="text-muted">
                        @if ($kategori->hargaAktif)
                            Diperbarui: {{ $kategori->hargaAktif->berlaku_mulai->translatedFormat('d M Y, H:i') }}
                        @else
                            Harga sedang diperbarui admin
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{ $daftarKategori->links('components.pagination') }}
    @endif
</section>
@endsection
