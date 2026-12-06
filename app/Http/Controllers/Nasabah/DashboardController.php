<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $nasabah = $request->user()->nasabah()->with('dompet')->firstOrFail();

        $setoranSelesaiQuery = Setoran::query()
            ->where('nasabah_id', $nasabah->id)
            ->where('status', Setoran::STATUS_SELESAI);

        $totalBeratKg = (float) (clone $setoranSelesaiQuery)->sum('total_berat_aktual');
        $totalPendapatan = (int) (clone $setoranSelesaiQuery)->sum('total_nilai');
        $jumlahSetoranSelesai = (int) (clone $setoranSelesaiQuery)->count();

        $setoranTerakhir = Setoran::query()
            ->where('nasabah_id', $nasabah->id)
            ->with('detailSetoran.kategoriSampah')
            ->orderByDesc('diajukan_pada')
            ->take(5)
            ->get();

        return view('nasabah.dashboard', [
            'nasabah' => $nasabah,
            'saldo' => (int) ($nasabah->dompet->saldo ?? 0),
            'totalBeratKg' => $totalBeratKg,
            'totalPendapatan' => $totalPendapatan,
            'jumlahSetoranSelesai' => $jumlahSetoranSelesai,
            'setoranTerakhir' => $setoranTerakhir,
        ]);
    }
}
