<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Masuk — SAKUBUMI')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    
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

            <div style="display: flex; gap: 0.6rem;">
                <a href="{{ route('beranda') }}" class="btn btn-secondary btn-sm">Beranda</a>
                <a href="{{ route('login.pilih') }}" class="btn btn-secondary btn-sm">Pilih Peran</a>
            </div>
        </div>
    </header>

    <main class="auth-shell">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div style="width: 100%; max-width: @yield('lebar_max', '460px');">
                <x-alert />
            </div>
            @yield('content')
        </div>
    </main>
    @stack('scripts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</body>
</html>
