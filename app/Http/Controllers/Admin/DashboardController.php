<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dompet;
use App\Models\Pencairan;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalSampahKg = (float) Setoran::where('status', Setoran::STATUS_SELESAI)->sum('total_berat_aktual');
        $totalTransaksi = Setoran::where('status', Setoran::STATUS_SELESAI)->count();
        $totalNilaiEkonomi = (int) Setoran::where('status', Setoran::STATUS_SELESAI)->sum('total_nilai');
        $totalSaldoNasabah = (int) Dompet::sum('saldo');
        $jumlahNasabahAktif = User::where('role', User::ROLE_NASABAH)->where('is_active', true)->count();
        $pencairanMenunggu = Pencairan::where('status', Pencairan::STATUS_DIAJUKAN)->count();

        $setoranTerbaru = Setoran::query()
            ->with(['nasabah.user'])
            ->orderByDesc('diajukan_pada')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalSampahKg' => $totalSampahKg,
            'totalTransaksi' => $totalTransaksi,
            'totalNilaiEkonomi' => $totalNilaiEkonomi,
            'totalSaldoNasabah' => $totalSaldoNasabah,
            'jumlahNasabahAktif' => $jumlahNasabahAktif,
            'pencairanMenunggu' => $pencairanMenunggu,
            'setoranTerbaru' => $setoranTerbaru,
        ]);
    }
}
