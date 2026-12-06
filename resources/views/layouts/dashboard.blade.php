@php
    $user = auth()->user();
    $role = $user?->role;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard') — SAKUBUMI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar-backdrop" data-sidebar-backdrop></div>

        <aside class="dashboard-sidebar" data-sidebar aria-label="Menu dashboard">
            <div>
                <div class="sidebar-header">
                    <a href="{{ route('beranda') }}" class="brand">
                        <span class="brand-mark" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                            </svg>
                        </span>
                        <span>SAKUBUMI</span>
                    </a>
                    <button type="button" class="nav-toggle sidebar-close-btn" data-sidebar-close aria-label="Tutup menu">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M18 6 6 18"/>
                            <path d="m6 6 12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="sidebar-nav">
                    @if ($role === 'nasabah')
                        <a href="{{ route('nasabah.dashboard') }}" class="sidebar-link {{ request()->routeIs('nasabah.dashboard') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="2"/>
                                <rect x="14" y="3" width="7" height="5" rx="2"/>
                                <rect x="14" y="12" width="7" height="9" rx="2"/>
                                <rect x="3" y="16" width="7" height="5" rx="2"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('nasabah.setoran.create') }}" class="sidebar-link {{ request()->routeIs('nasabah.setoran.create') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v8"/>
                                <path d="M8 12h8"/>
                            </svg>
                            <span>Ajukan Setoran</span>
                        </a>
                        <a href="{{ route('nasabah.setoran.index') }}" class="sidebar-link {{ request()->routeIs('nasabah.setoran.index', 'nasabah.setoran.show') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                <rect x="9" y="3" width="6" height="4" rx="1"/>
                                <path d="M9 12h6"/>
                                <path d="M9 16h4"/>
                            </svg>
                            <span>Riwayat Setoran</span>
                        </a>
                        <a href="{{ route('nasabah.dompet.index') }}" class="sidebar-link {{ request()->routeIs('nasabah.dompet.*') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                                <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                            </svg>
                            <span>Dompet &amp; Saldo</span>
                        </a>
                        <a href="{{ route('nasabah.pencairan.index') }}" class="sidebar-link {{ request()->routeIs('nasabah.pencairan.*') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="M12 2v20"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                            <span>Pencairan Saldo</span>
                        </a>
                    @elseif ($role === 'petugas')
                        <a href="{{ route('petugas.dashboard') }}" class="sidebar-link {{ request()->routeIs('petugas.dashboard') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="2"/>
                                <rect x="14" y="3" width="7" height="5" rx="2"/>
                                <rect x="14" y="12" width="7" height="9" rx="2"/>
                                <rect x="3" y="16" width="7" height="5" rx="2"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('petugas.antrean') }}" class="sidebar-link {{ request()->routeIs('petugas.antrean', 'petugas.setoran.show') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                                <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                                <path d="M7 21h10"/>
                                <path d="M12 3v18"/>
                            </svg>
                            <span>Antrean Setoran</span>
                        </a>
                        <a href="{{ route('petugas.riwayat') }}" class="sidebar-link {{ request()->routeIs('petugas.riwayat') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <polyline points="12 7 12 12 15 14"/>
                            </svg>
                            <span>Riwayat Penimbangan</span>
                        </a>
                    @elseif ($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="2"/>
                                <rect x="14" y="3" width="7" height="5" rx="2"/>
                                <rect x="14" y="12" width="7" height="9" rx="2"/>
                                <rect x="3" y="16" width="7" height="5" rx="2"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.kategori.index') }}" class="sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/>
                                <circle cx="7" cy="7" r="1.5"/>
                            </svg>
                            <span>Kategori &amp; Harga</span>
                        </a>
                        <a href="{{ route('admin.setoran.index') }}" class="sidebar-link {{ request()->routeIs('admin.setoran.*') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                <rect x="9" y="3" width="6" height="4" rx="1"/>
                                <path d="M9 12h6"/>
                            </svg>
                            <span>Transaksi Setoran</span>
                        </a>
                        <a href="{{ route('admin.pencairan.index') }}" class="sidebar-link {{ request()->routeIs('admin.pencairan.*') ? 'is-active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path d="M12 2v20"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                            <span>Verifikasi Pencairan</span>
                        </a>
                    @endif

                    <a href="{{ route('beranda') }}" class="sidebar-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span>Halaman Publik</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="user-pill">
                    <div class="user-pill-role">{{ $role }}</div>
                    <div class="user-pill-name">{{ $user?->name }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">{{ $user?->email }}</div>
                </div>

                <form method="POST" action="{{ route('logout') }}" data-loading-form>
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="width: 100%;" data-loading-text="Keluar...">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="dashboard-main">
            <header class="dashboard-topbar">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <button type="button" class="nav-toggle sidebar-open-btn" data-sidebar-open aria-label="Buka menu dashboard">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M4 7h16"/>
                            <path d="M4 12h16"/>
                            <path d="M4 17h16"/>
                        </svg>
                    </button>
                    <h1 class="dashboard-topbar-title">@yield('judul', 'Dashboard')</h1>
                </div>

                <span class="badge badge-success">{{ ucfirst((string) $role) }}</span>
            </header>

            <main class="dashboard-content">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <x-confirm-modal />
    @stack('scripts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</body>
</html>
