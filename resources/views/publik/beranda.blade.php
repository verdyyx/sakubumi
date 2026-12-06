@extends('layouts.publik')
@section('judul', 'SAKUBUMI — Platform Bank Sampah Digital')
@section('content')

@php
    $heroFoto = file_exists(public_path('images/hero.jpg')) ? asset('images/hero.jpg') : null;
@endphp

<section class="hero-home">
    @if ($heroFoto)
        <img src="{{ $heroFoto }}" alt="" class="hero-home__bg">
    @endif

    <div class="container hero-home__content">
        <h1>Dari Sampah Menjadi <span class="text-accent">Berkah</span></h1>
        <p>
            SAKUBUMI membantu keluarga dan komunitas memilah sampah dengan benar,
            mencatat penimbangan secara transparan, dan mengubahnya menjadi tabungan bernilai ekonomi.
        </p>

        <div class="hero-home__bar">
            <span>Mari Bergabung Bersama SAKUBUMI.</span>
            <div class="hero-home__actions">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary">Buka Dashboard Saya</a>
                @else
                    <a href="{{ route('login.pilih') }}" class="btn btn-secondary">Masuk ke Akun</a>
                    <a href="{{ route('daftar.form') }}" class="btn btn-primary">Daftar Nasabah Gratis</a>
                @endauth
            </div>
        </div>
    </div>
</section>

<section id="pilar" class="container section">
    <h2 class="section-heading">Tiga Pilar SAKUBUMI</h2>
    <p class="section-subheading">Bukan sekadar menjual sampah, tetapi membangun kebiasaan berkelanjutan.</p>

    <div class="grid grid-3">
        <article class="card">
            <div class="brand-mark" style="margin-bottom: 0.85rem;" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                </svg>
            </div>
            <h3 class="card-title" style="margin-bottom: 0.45rem;">1. Edukasi</h3>
            <p class="text-muted" style="margin: 0;">
                Panduan praktis pemilahan organik dan anorganik, tips pengurangan limbah rumah tangga, serta wawasan daur ulang.
            </p>
        </article>

        <article class="card">
            <div class="brand-mark" style="margin-bottom: 0.85rem;" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                    <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                    <path d="M7 21h10"/>
                    <path d="M12 3v18"/>
                </svg>
            </div>
            <h3 class="card-title" style="margin-bottom: 0.45rem;">2. Pengelolaan</h3>
            <p class="text-muted" style="margin: 0;">
                Pengajuan setoran terjadwal, penimbangan aktual oleh petugas, dan pencatatan riwayat transaksi yang rapi.
            </p>
        </article>

        <article class="card">
            <div class="brand-mark" style="margin-bottom: 0.85rem;" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                </svg>
            </div>
            <h3 class="card-title" style="margin-bottom: 0.45rem;">3. Ekonomi</h3>
            <p class="text-muted" style="margin: 0;">
                Setiap kilogram sampah tervalidasi langsung menjadi saldo rupiah di dompet digital nasabah dan dapat dicairkan.
            </p>
        </article>
    </div>
</section>

<section class="container section">
    <h2 class="section-heading">Cara Kerja 5 Langkah</h2>
    <p class="section-subheading">Alur transparan dari rumah hingga saldo masuk ke dompet Anda.</p>

    <div class="grid grid-3">
        @php
            $langkah = [
                ['no' => '01', 'judul' => 'Daftar & Pilah', 'isi' => 'Buat akun nasabah dan pisahkan sampah bersih sesuai kategori.'],
                ['no' => '02', 'judul' => 'Ajukan Setoran', 'isi' => 'Pilih jenis sampah serta isi perkiraan berat melalui dashboard.'],
                ['no' => '03', 'judul' => 'Penimbangan Petugas', 'isi' => 'Petugas memeriksa kondisi sampah dan mencatat berat aktual.'],
                ['no' => '04', 'judul' => 'Validasi & Masuk Saldo', 'isi' => 'Saat disetujui, nilai rupiah otomatis tercatat di dompet digital.'],
                ['no' => '05', 'judul' => 'Ajukan Pencairan', 'isi' => 'Cairkan saldo via transfer bank, e-wallet, atau tunai.'],
            ];
        @endphp

        @foreach ($langkah as $item)
            <div class="card">
                <span class="badge badge-success" style="margin-bottom: 0.6rem;">Langkah {{ $item['no'] }}</span>
                <h3 class="card-title" style="margin-bottom: 0.35rem;">{{ $item['judul'] }}</h3>
                <p class="text-muted" style="margin: 0; font-size: 0.9rem;">{{ $item['isi'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="katalog-ringkas" class="container section">
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 0.75rem; margin-bottom: 1.4rem;">
        <div>
            <h2 class="section-heading">Harga Sampah Terbaru</h2>
            <p class="section-subheading" style="margin-bottom: 0;">Acuan nilai beli per kilogram untuk kategori sampah aktif saat ini.</p>
        </div>
        <div class="harga-slider__controls">
            @if ($kategoriTerbaru->isNotEmpty())
                <button type="button" class="slider-btn" data-slider-prev aria-label="Geser ke kiri">&#10094;</button>
                <button type="button" class="slider-btn" data-slider-next aria-label="Geser ke kanan">&#10095;</button>
            @endif
            <a href="{{ route('katalog.index') }}" class="btn btn-secondary btn-sm">Lihat Semua Katalog</a>
        </div>
    </div>

    @if ($kategoriTerbaru->isEmpty())
        <x-empty-state judul="Belum ada kategori sampah" deskripsi="Admin belum menambahkan daftar kategori sampah." />
    @else
        <div class="harga-slider__track" tabindex="0" role="region" aria-label="Daftar harga sampah">
            @foreach ($kategoriTerbaru as $kategori)
                <article class="card harga-slide">
                    @if ($kategori->gambar)
                        <div class="katalog-thumb">
                            <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="Gambar {{ $kategori->nama }}">
                        </div>
                    @endif
                    <div class="card-header" style="margin-bottom: 0.5rem;">
                        <h3 class="card-title">{{ $kategori->nama }}</h3>
                        <span class="badge badge-success">
                            {{ $kategori->hargaAktif ? \App\Support\Format::rupiah($kategori->hargaAktif->harga_per_kg) . '/kg' : 'Belum diatur' }}
                        </span>
                    </div>
                    <p class="text-muted" style="margin: 0 0 0.75rem; font-size: 0.9rem;">{{ $kategori->deskripsi }}</p>
                    @if ($kategori->hargaAktif)
                        <div class="text-muted" style="font-size: 0.8rem;">
                            Diperbarui: {{ $kategori->hargaAktif->berlaku_mulai->translatedFormat('d M Y') }}
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
        @endif
</section>

<section id="edukasi-ringkas" class="container section">
    <h2 class="section-heading">Artikel Edukasi Terbaru</h2>
    <p class="section-subheading">Pelajari cara memilah dan mengolah sampah agar bernilai lebih tinggi.</p>

    @if ($artikelTerbaru->isEmpty())
        <x-empty-state judul="Belum ada artikel edukasi" deskripsi="Artikel edukasi akan segera diterbitkan oleh tim SAKUBUMI." />
    @else
        <div class="grid grid-3">
            @foreach ($artikelTerbaru as $artikel)
                <article class="card">
                    <span class="badge badge-info" style="margin-bottom: 0.65rem;">{{ $artikel->labelKategori() }}</span>
                    <h3 class="card-title" style="margin-bottom: 0.45rem;">{{ $artikel->judul }}</h3>
                    <p class="text-muted" style="margin: 0 0 0.85rem; font-size: 0.9rem;">{{ $artikel->ringkasan }}</p>
                    <div class="text-muted" style="font-size: 0.8rem;">
                        Terbit {{ $artikel->diterbitkan_pada?->translatedFormat('d M Y') }}
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
