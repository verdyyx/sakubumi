<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\DaftarRequest;
use App\Models\Dompet;
use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DaftarController extends Controller
{
    public function form(): View
    {
        return view('auth.daftar');
    }

    public function proses(DaftarRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => trim($request->string('name')->toString()),
                'email' => Str::lower(trim($request->string('email')->toString())),
                'password' => $request->string('password')->toString(),
                'role' => User::ROLE_NASABAH,
                'is_active' => true,
            ]);

            $nasabah = Nasabah::create([
                'user_id' => $user->id,
                'kode_nasabah' => $this->buatKodeNasabahUnik($user->id),
                'no_hp' => trim($request->string('no_hp')->toString()),
                'alamat' => trim($request->string('alamat')->toString()),
            ]);

            Dompet::create([
                'nasabah_id' => $nasabah->id,
                'saldo' => 0,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('nasabah.dashboard')
            ->with('success', 'Pendaftaran berhasil. Dompet SAKUBUMI Anda sudah siap digunakan.');
    }

    private function buatKodeNasabahUnik(int $userId): string
    {
        $kode = 'NSB-' . str_pad((string) $userId, 4, '0', STR_PAD_LEFT);
        if (Nasabah::where('kode_nasabah', $kode)->exists()) {
            $kode = 'NSB-' . str_pad((string) ((int) Nasabah::max('id') + 1), 4, '0', STR_PAD_LEFT);
        }

        return $kode;
    }
}
