<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TolakSetoranRequest;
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
        $status = $request->string('status')->toString();
        $cari = trim($request->string('cari')->toString());
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $daftarSetoran = Setoran::query()
            ->with(['nasabah.user', 'petugas', 'detailSetoran.kategoriSampah'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($dari !== '', fn ($q) => $q->whereDate('diajukan_pada', '>=', $dari))
            ->when($sampai !== '', fn ($q) => $q->whereDate('diajukan_pada', '<=', $sampai))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('kode_setoran', 'like', '%' . $cari . '%')
                        ->orWhereHas('nasabah.user', fn ($u) => $u->where('name', 'like', '%' . $cari . '%'));
                });
            })
            ->orderByDesc('diajukan_pada')
            ->paginate(12)
            ->withQueryString();

        return view('admin.setoran.index', [
            'daftarSetoran' => $daftarSetoran,
            'status' => $status,
            'cari' => $cari,
            'dari' => $dari,
            'sampai' => $sampai,
        ]);
    }

    public function show(Setoran $setoran): View
    {
        $setoran->load([
            'nasabah.user',
            'detailSetoran.kategoriSampah.hargaAktif',
            'petugas',
            'validator',
        ]);

        return view('admin.setoran.show', [
            'setoran' => $setoran,
        ]);
    }

    public function validasi(Request $request, Setoran $setoran): RedirectResponse
    {
        try {
            $this->setoranService->validasi($setoran, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.setoran.show', $setoran)
            ->with('success', 'Setoran disetujui dan saldo nasabah telah diperbarui.');
    }

    public function tolak(TolakSetoranRequest $request, Setoran $setoran): RedirectResponse
    {
        $this->authorize('reject', $setoran);

        try {
            $this->setoranService->tolak($setoran, $request->user(), $request->validated('alasan_penolakan'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.setoran.show', $setoran)
            ->with('success', 'Setoran telah ditolak.');
    }
}
