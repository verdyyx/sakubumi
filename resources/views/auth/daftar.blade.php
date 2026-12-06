@extends('layouts.auth')

@section('judul', 'Daftar Nasabah — SAKUBUMI')
@section('lebar_max', '520px')

@section('content')
<div class="card auth-box" style="max-width: 520px;">
    <div style="margin-bottom: 1.4rem;">
        <span class="badge badge-success" style="margin-bottom: 0.65rem;">Pendaftaran Nasabah</span>
        <h1 style="margin: 0 0 0.35rem; font-size: 1.45rem;">Buat Akun SAKUBUMI</h1>
        <p class="text-muted" style="margin: 0; font-size: 0.92rem;">
            Daftar gratis untuk mulai menabung sampah terpilah. Dompet digital otomatis dibuat setelah mendaftar.
        </p>
    </div>

    <form method="POST" action="{{ route('daftar.proses') }}" data-loading-form>
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Contoh: Siti Aminah" required autofocus>
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="0812xxxxxxxx" required>
            @error('no_hp')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="alamat" class="form-label">Alamat Lengkap</label>
            <textarea id="alamat" name="alamat" class="form-control" placeholder="Jalan, nomor rumah, RT/RW, kelurahan" required>{{ old('alamat') }}</textarea>
            @error('alamat')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input id="password" type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Ulangi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;" data-loading-text="Mendaftarkan akun...">
            Daftar &amp; Buat Dompet
        </button>
    </form>

    <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle); text-align: center; font-size: 0.9rem;">
        <span class="text-muted">Sudah punya akun nasabah?</span>
        <a href="{{ route('login.form', ['role' => 'nasabah']) }}" style="font-weight: 600;">Masuk di sini</a>
    </div>
</div>
@endsection
