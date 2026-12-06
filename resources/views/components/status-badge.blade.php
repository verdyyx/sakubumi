@props(['status'])

@php
    $map = [
        'diajukan' => ['label' => 'Diajukan', 'class' => 'badge-warning'],
        'ditimbang' => ['label' => 'Ditimbang', 'class' => 'badge-info'],
        'selesai' => ['label' => 'Selesai', 'class' => 'badge-success'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'badge-info'],
        'dibayar' => ['label' => 'Dibayar', 'class' => 'badge-success'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'badge-danger'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'badge-neutral'],
        'terbit' => ['label' => 'Terbit', 'class' => 'badge-success'],
        'draft' => ['label' => 'Draft', 'class' => 'badge-neutral'],
    ];
    $item = $map[$status] ?? ['label' => ucfirst((string) $status), 'class' => 'badge-neutral'];
@endphp

<span class="badge {{ $item['class'] }}">{{ $item['label'] }}</span>
