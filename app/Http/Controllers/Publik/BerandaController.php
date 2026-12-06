<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\ArtikelEdukasi;
use App\Models\KategoriSampah;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        $kategoriTerbaru = KategoriSampah::query()
            ->where('is_aktif', true)
            ->with('hargaAktif')
            ->orderBy('nama')
            ->take(5)
            ->get();

        $artikelTerbaru = ArtikelEdukasi::query()
            ->where('status', ArtikelEdukasi::STATUS_TERBIT)
            ->with('penulis')
            ->orderByDesc('diterbitkan_pada')
            ->take(3)
            ->get();

        return view('publik.beranda', [
            'kategoriTerbaru' => $kategoriTerbaru,
            'artikelTerbaru' => $artikelTerbaru,
        ]);
    }
}
