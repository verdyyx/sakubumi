@props([
    'judul' => 'Belum ada data',
    'deskripsi' => 'Data yang Anda cari belum tersedia saat ini.',
    'aksiLabel' => null,
    'aksiHref' => null,
])

<div class="empty-state">
    <div class="empty-state-icon" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
            <path d="m3.3 7 8.7 5 8.7-5"/>
            <path d="M12 22V12"/>
        </svg>
    </div>
    <h3>{{ $judul }}</h3>
    <p>{{ $deskripsi }}</p>
    @if ($aksiLabel && $aksiHref)
        <a href="{{ $aksiHref }}" class="btn btn-primary btn-sm">{{ $aksiLabel }}</a>
    @endif
</div>
