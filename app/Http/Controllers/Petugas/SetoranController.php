<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\TimbangSetoranRequest;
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

    public function antrean(Request $request): View
    {
        $status = $request->string('status')->toString();
        $cari = trim($request->string('cari')->toString());

        $daftarSetoran = Setoran::query()
            ->whereIn('status', [Setoran::STATUS_DIAJUKAN, Setoran::STATUS_DITIMBANG])
            ->with(['nasabah.user', 'detailSetoran.kategoriSampah'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('kode_setoran', 'like', '%' . $cari . '%')
                        ->orWhereHas('nasabah.user', fn ($u) => $u->where('name', 'like', '%' . $cari . '%'));
                });
            })
            ->orderBy('diajukan_pada')
            ->paginate(12)
            ->withQueryString();

        return view('petugas.setoran.antrean', [
            'daftarSetoran' => $daftarSetoran,
            'status' => $status,
            'cari' => $cari,
        ]);
    }

    public function riwayat(Request $request): View
    {
        $userId = $request->user()->id;
        $status = $request->string('status')->toString();

        $daftarSetoran = Setoran::query()
            ->where(function ($q) use ($userId) {
                $q->where('petugas_id', $userId)
                    ->orWhere('divalidasi_oleh', $userId);
            })
            ->with(['nasabah.user', 'detailSetoran.kategoriSampah'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('petugas.setoran.riwayat', [
            'daftarSetoran' => $daftarSetoran,
            'status' => $status,
        ]);
    }

    public function show(Setoran $setoran): View
    {
        $this->authorize('view', $setoran);

        $setoran->load([
            'nasabah.user',
            'detailSetoran.kategoriSampah.hargaAktif',
            'petugas',
            'validator',
        ]);

        return view('petugas.setoran.show', [
            'setoran' => $setoran,
        ]);
    }

    public function timbang(TimbangSetoranRequest $request, Setoran $setoran): RedirectResponse
    {
        $this->authorize('weigh', $setoran);

        try {
            $this->setoranService->timbang(
                setoran: $setoran,
                petugas: $request->user(),
                beratAktualPerDetail: $request->validated('berat_aktual'),
                catatanPetugas: $request->validated('catatan_petugas')
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('petugas.setoran.show', $setoran)
            ->with('success', 'Hasil penimbangan tersimpan. Silakan periksa kembali dan lakukan validasi.');
    }

    public function validasi(Request $request, Setoran $setoran): RedirectResponse
    {
        if (! $request->user()->isPetugas()) {
            abort(403);
        }

        try {
            $this->setoranService->validasi($setoran, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('petugas.setoran.show', $setoran)
            ->with('success', 'Setoran disetujui. Saldo nasabah telah bertambah.');
    }

    public function tolak(TolakSetoranRequest $request, Setoran $setoran): RedirectResponse
    {
        $this->authorize('reject', $setoran);

        try {
            $this->setoranService->tolak($setoran, $request->user(), $request->validated('alasan_penolakan'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('petugas.setoran.show', $setoran)
            ->with('success', 'Setoran telah ditolak dengan alasan tercatat.');
    }
}
