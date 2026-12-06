<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProsesPencairanRequest;
use App\Models\Pencairan;
use App\Services\PencairanService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PencairanController extends Controller
{
    public function __construct(
        private readonly PencairanService $pencairanService
    ) {
    }

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $metode = $request->string('metode')->toString();
        $cari = trim($request->string('cari')->toString());

        $daftarPencairan = Pencairan::query()
            ->with(['nasabah.user', 'pemroses'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($metode !== '', fn ($q) => $q->where('metode', $metode))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('kode_pencairan', 'like', '%' . $cari . '%')
                        ->orWhereHas('nasabah.user', fn ($u) => $u->where('name', 'like', '%' . $cari . '%'));
                });
            })
            ->orderByDesc('diajukan_pada')
            ->paginate(12)
            ->withQueryString();

        return view('admin.pencairan.index', [
            'daftarPencairan' => $daftarPencairan,
            'status' => $status,
            'metode' => $metode,
            'cari' => $cari,
        ]);
    }

    public function show(Pencairan $pencairan): View
    {
        $pencairan->load(['nasabah.user', 'nasabah.dompet', 'pemroses']);

        return view('admin.pencairan.show', [
            'pencairan' => $pencairan,
        ]);
    }

    public function setujui(ProsesPencairanRequest $request, Pencairan $pencairan): RedirectResponse
    {
        try {
            $this->pencairanService->setujui(
                pencairan: $pencairan,
                admin: $request->user(),
                catatanAdmin: $request->validated('catatan_admin')
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.pencairan.show', $pencairan)
            ->with('success', 'Pengajuan pencairan disetujui dan siap dibayarkan.');
    }

    public function bayar(ProsesPencairanRequest $request, Pencairan $pencairan): RedirectResponse
    {
        try {
            $this->pencairanService->tandaiDibayar(
                pencairan: $pencairan,
                admin: $request->user(),
                catatanAdmin: $request->validated('catatan_admin')
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.pencairan.show', $pencairan)
            ->with('success', 'Pencairan ditandai sudah dibayar.');
    }

    public function tolak(ProsesPencairanRequest $request, Pencairan $pencairan): RedirectResponse
    {
        try {
            $this->pencairanService->tolak(
                pencairan: $pencairan,
                admin: $request->user(),
                catatanAdmin: $request->validated('catatan_admin')
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.pencairan.show', $pencairan)
            ->with('success', 'Pencairan ditolak dan saldo telah dikembalikan ke dompet nasabah.');
    }
}
