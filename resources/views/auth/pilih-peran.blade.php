@extends('layouts.auth')

@section('judul', 'Pilih Peran Masuk — SAKUBUMI')
@section('lebar_max', '960px')

@section('content')
<div style="width: 100%; max-width: 960px;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <span class="hero-badge">Akses Terpisah Per Peran</span>
        <h1 style="margin: 0 0 0.5rem; font-size: clamp(1.5rem, 3vw, 2.1rem);">Pilih Peran Anda</h1>
        <p class="text-muted" style="margin: 0;">Masuk melalui portal yang sesuai dengan peran akun Anda di SAKUBUMI.</p>
    </div>

    <div class="role-grid">
        <article class="card role-card">
            <div>
                <div class="brand-mark" style="margin-bottom: 1rem;" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <h2 class="card-title" style="margin-bottom: 0.45rem;">Nasabah</h2>
                <p class="text-muted" style="margin: 0; font-size: 0.92rem;">
                    Ajukan setoran sampah terpilah, pantau status penimbangan, lihat saldo tabungan, dan ajukan pencairan.
                </p>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.55rem;">
                <a href="{{ route('login.form', ['role' => 'nasabah']) }}" class="btn btn-primary" style="width: 100%;">
                    Masuk sebagai Nasabah
                </a>
                <a href="{{ route('daftar.form') }}" class="btn btn-secondary btn-sm" style="width: 100%;">
                    Belum punya akun? Daftar Nasabah
                </a>
            </div>
        </article>

        <article class="card role-card">
            <div>
                <div class="brand-mark" style="margin-bottom: 1rem;" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                        <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                        <path d="M7 21h10"/>
                        <path d="M12 3v18"/>
                        <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>
                    </svg>
                </div>
                <h2 class="card-title" style="margin-bottom: 0.45rem;">Petugas</h2>
                <p class="text-muted" style="margin: 0; font-size: 0.92rem;">
                    Terima antrean setoran nasabah, input berat aktual penimbangan, dan lakukan validasi setoran.
                </p>
            </div>
            <a href="{{ route('login.form', ['role' => 'petugas']) }}" class="btn btn-primary" style="width: 100%;">
                Masuk sebagai Petugas
            </a>
        </article>

        <article class="card role-card">
            <div>
                <div class="brand-mark" style="margin-bottom: 1rem;" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <h2 class="card-title" style="margin-bottom: 0.45rem;">Admin</h2>
                <p class="text-muted" style="margin: 0; font-size: 0.92rem;">
                    Kelola akun petugas dan nasabah, atur katalog harga sampah, verifikasi pencairan, artikel, dan laporan.
                </p>
            </div>
            <a href="{{ route('login.form', ['role' => 'admin']) }}" class="btn btn-primary" style="width: 100%;">
                Masuk sebagai Admin
            </a>
        </article>
    </div>
</div>
@endsection
