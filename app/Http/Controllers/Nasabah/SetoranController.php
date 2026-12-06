<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Nasabah\AjukanSetoranRequest;
use App\Models\KategoriSampah;
use App\Models\Setoran;
use App\Services\SetoranService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SetoranController extends Controller
{
    public function __construct(
        private readonly SetoranService $setoranService
    ) {
    }

    public function index(Request $request): View
    {
        $nasabah = $request->user()->nasabah()->firstOrFail();
        $status = $request->string('status')->toString();
        $cari = trim($request->string('cari')->toString());

        $daftarSetoran = Setoran::query()
            ->where('nasabah_id', $nasabah->id)
            ->with(['detailSetoran.kategoriSampah'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where('kode_setoran', 'like', '%' . $cari . '%'))
            ->orderByDesc('diajukan_pada')
            ->paginate(10)
            ->withQueryString();

        return view('nasabah.setoran.index', [
            'daftarSetoran' => $daftarSetoran,
            'status' => $status,
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        $daftarKategori = KategoriSampah::query()
            ->where('is_aktif', true)
            ->with('hargaAktif')
            ->orderBy('nama')
            ->get();

        return view('nasabah.setoran.create', [
            'daftarKategori' => $daftarKategori,
        ]);
    }

    public function store(AjukanSetoranRequest $request): RedirectResponse
    {
        $nasabah = $request->user()->nasabah()->firstOrFail();

        $setoran = $this->setoranService->ajukan(
            nasabah: $nasabah,
            items: $request->validated('items'),
            catatanNasabah: $request->validated('catatan_nasabah')
        );

        return redirect()->route('nasabah.setoran.show', $setoran)
            ->with('success', 'Setoran ' . $setoran->kode_setoran . ' berhasil diajukan. Silakan bawa sampah ke titik timbang.');
    }

    public function show(Setoran $setoran): View
    {
        $this->authorize('view', $setoran);

        $setoran->load([
            'detailSetoran.kategoriSampah.hargaAktif',
            'petugas',
            'validator',
        ]);

        return view('nasabah.setoran.show', [
            'setoran' => $setoran,
        ]);
    }

    public function batalkan(Request $request, Setoran $setoran): RedirectResponse
    {
        $this->authorize('cancel', $setoran);

        try {
            $this->setoranService->batalkanOlehNasabah($setoran, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('nasabah.setoran.show', $setoran)
            ->with('success', 'Setoran ' . $setoran->kode_setoran . ' telah dibatalkan.');
    }
}
