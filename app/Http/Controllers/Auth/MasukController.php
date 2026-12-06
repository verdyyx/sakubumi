<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\MasukRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MasukController extends Controller
{
    private const PERAN_DIIZINKAN = [
        User::ROLE_NASABAH => [
            'judul' => 'Masuk sebagai Nasabah',
            'deskripsi' => 'Kelola setoran sampah, pantau saldo tabungan, dan ajukan pencairan.',
        ],
        User::ROLE_PETUGAS => [
            'judul' => 'Masuk sebagai Petugas',
            'deskripsi' => 'Periksa antrean setoran, catat berat aktual, dan validasi transaksi.',
        ],
        User::ROLE_ADMIN => [
            'judul' => 'Masuk sebagai Admin',
            'deskripsi' => 'Kelola pengguna, katalog harga, pencairan, edukasi, dan laporan.',
        ],
    ];

    public function form(string $role): View
    {
        $infoPeran = $this->resolveRole($role);

        return view('auth.masuk', [
            'role' => $role,
            'infoPeran' => $infoPeran,
        ]);
    }

    public function proses(MasukRequest $request, string $role): RedirectResponse
    {
        $this->resolveRole($role);
        $throttleKey = $this->throttleKey($request, $role);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detik = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => __('auth.throttle', ['seconds' => $detik]),
            ]);
        }

        $kredensial = [
            'email' => Str::lower(trim($request->string('email')->toString())),
            'password' => $request->string('password')->toString(),
            'role' => $role,
        ];

        if (! Auth::attempt($kredensial, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi admin SAKUBUMI.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended(route($user->dashboardRouteName()))
            ->with('success', 'Selamat datang kembali, ' . $user->name . '.');
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.pilih')
            ->with('success', 'Anda telah keluar dari akun SAKUBUMI.');
    }

    private function resolveRole(string $role): array
    {
        if (! array_key_exists($role, self::PERAN_DIIZINKAN)) {
            abort(404);
        }

        return self::PERAN_DIIZINKAN[$role];
    }

    private function throttleKey(Request $request, string $role): string
    {
        return Str::transliterate(Str::lower($request->input('email', '')) . '|' . $role . '|' . $request->ip());
    }
}
