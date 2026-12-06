@extends('layouts.publik')

@section('judul', 'Halaman Tidak Ditemukan (404) — SAKUBUMI')

@section('content')
<section class="container section" style="max-width: 640px; text-align: center; padding-top: 3rem;">
    <div class="card">
        <span class="badge badge-neutral" style="margin-bottom: 0.85rem;">404</span>
        <h1 style="margin: 0 0 0.5rem;">Halaman Tidak Ditemukan</h1>
        <p class="text-muted" style="margin: 0 0 1.4rem;">
            Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.
        </p>
        <a href="{{ route('beranda') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</section>
@endsection
