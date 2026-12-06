@extends('layouts.auth')

@section('judul', $infoPeran['judul'] . ' — SAKUBUMI')

@section('content')
<div class="card auth-box">
    <div style="margin-bottom: 1.4rem;">
        <span class="badge badge-success" style="margin-bottom: 0.65rem;">Portal {{ ucfirst($role) }}</span>
        <h1 style="margin: 0 0 0.35rem; font-size: 1.45rem;">{{ $infoPeran['judul'] }}</h1>
        <p class="text-muted" style="margin: 0; font-size: 0.92rem;">{{ $infoPeran['deskripsi'] }}</p>
    </div>

    <form method="POST" action="{{ route('login.proses', ['role' => $role]) }}" data-loading-form>
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                placeholder="nama@sakubumi.id"
                required
                autofocus
            >
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Kata Sandi</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan kata sandi"
                required
            >
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
            <label class="form-check">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                <span>Ingat saya</span>
            </label>
            <a href="{{ route('login.pilih') }}" style="font-size: 0.88rem;">Ganti peran</a>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;" data-loading-text="Memeriksa akun...">
            Masuk ke Dashboard {{ ucfirst($role) }}
        </button>
    </form>

    @if ($role === 'nasabah')
        <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle); text-align: center; font-size: 0.9rem;">
            <span class="text-muted">Belum terdaftar sebagai nasabah?</span>
            <a href="{{ route('daftar.form') }}" style="font-weight: 600;">Daftar sekarang</a>
        </div>
    @else
        <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle); text-align: center; font-size: 0.85rem;" class="text-muted">
            Akun {{ $role }} hanya dibuat dan dikelola oleh Admin SAKUBUMI.
        </div>
    @endif
</div>
@endsection
