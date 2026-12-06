<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'SAKUBUMI — Bank Sampah Digital')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/resources/css/app.css">
</head>
<body>
    <header class="site-header">
        <div class="container site-header-inner">
            <a href="{{ route('beranda') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </span>
                <span>SAKUBUMI</span>
            </a>

            <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false" aria-label="Buka menu navigasi">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="M4 7h16"/>
                    <path d="M4 12h16"/>
                    <path d="M4 17h16"/>
                </svg>
            </button>

            <nav class="site-nav" data-site-nav aria-label="Navigasi utama">
                <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ route('beranda') }}#pilar" class="nav-link">Tiga Pilar</a>
                <a href="{{ route('katalog.index') }}" class="nav-link {{ request()->routeIs('katalog.*') ? 'is-active' : '' }}">Katalog Harga</a>
                <a href="{{ route('beranda') }}#edukasi-ringkas" class="nav-link">Edukasi</a>

                <div class="nav-actions">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary btn-sm">Dashboard Saya</a>
                    @else
                        <a href="{{ route('login.pilih') }}" class="btn btn-secondary btn-sm">Masuk</a>
                        <a href="{{ route('daftar.form') }}" class="btn btn-primary btn-sm">Daftar Nasabah</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="container" style="padding-top: 1.25rem;">
            <x-alert />
        </div>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div>
                <strong>&copySAKUBUMI</strong> — Saku Terisi, Bumi Terjaga.
            </div>
            <div>Platform Bank Sampah: Edukasi, Pengelolaan, dan Nilai Ekonomi.</div>
        </div>
    </footer>

    <x-confirm-modal />
    @stack('scripts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</body>
</html>
