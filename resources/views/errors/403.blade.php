@extends('layouts.publik')

@section('judul', 'Akses Ditolak (403) — SAKUBUMI')

@section('content')
<section class="container section" style="max-width: 640px; text-align: center; padding-top: 3rem;">
    <div class="card">
        <span class="badge badge-danger" style="margin-bottom: 0.85rem;">Akses Dibatasi</span>
        <h1 style="margin: 0 0 0.5rem;">403 — Halaman Khusus Peran Lain</h1>
        <p class="text-muted" style="margin: 0 0 1.4rem;">
            Anda tidak memiliki hak akses untuk membuka halaman ini. Pastikan Anda membuka menu sesuai peran akun Anda.
        </p>
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem;">
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary">
                    Kembali ke Dashboard {{ ucfirst(auth()->user()->role) }}
                </a>
            @else
                <a href="{{ route('login.pilih') }}" class="btn btn-primary">Pilih Peran Masuk</a>
            @endauth
            <a href="{{ route('beranda') }}" class="btn btn-secondary">Ke Beranda</a>
        </div>
    </div>
</section>
@endsection
