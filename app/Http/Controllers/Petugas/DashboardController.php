<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Setoran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $menungguTimbang = Setoran::where('status', Setoran::STATUS_DIAJUKAN)->count();
        $menungguValidasi = Setoran::where('status', Setoran::STATUS_DITIMBANG)->count();
        $ditimbangHariIni = Setoran::whereDate('ditimbang_pada', today())->count();
        $selesaiHariIni = Setoran::where('status', Setoran::STATUS_SELESAI)
            ->whereDate('divalidasi_pada', today())
            ->count();

        $antreanTerbaru = Setoran::query()
            ->whereIn('status', [Setoran::STATUS_DIAJUKAN, Setoran::STATUS_DITIMBANG])
            ->with(['nasabah.user', 'detailSetoran.kategoriSampah'])
            ->orderBy('diajukan_pada')
            ->take(5)
            ->get();

        return view('petugas.dashboard', [
            'menungguTimbang' => $menungguTimbang,
            'menungguValidasi' => $menungguValidasi,
            'ditimbangHariIni' => $ditimbangHariIni,
            'selesaiHariIni' => $selesaiHariIni,
            'antreanTerbaru' => $antreanTerbaru,
        ]);
    }
}
