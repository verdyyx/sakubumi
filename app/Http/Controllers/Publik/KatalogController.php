<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\KategoriSampah;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim($request->string('cari')->toString());

        $kategori = KategoriSampah::query()
            ->where('is_aktif', true)
            ->with('hargaAktif')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', '%' . $cari . '%')
                        ->orWhere('deskripsi', 'like', '%' . $cari . '%');
                });
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('publik.katalog', [
            'daftarKategori' => $kategori,
            'cari' => $cari,
        ]);
    }
}
