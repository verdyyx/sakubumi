<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Nasabah\AjukanPencairanRequest;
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
        $nasabah = $request->user()->nasabah()->with('dompet')->firstOrFail();
        $status = $request->string('status')->toString();

        $daftarPencairan = Pencairan::query()
            ->where('nasabah_id', $nasabah->id)
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('diajukan_pada')
            ->paginate(10)
            ->withQueryString();

        return view('nasabah.pencairan.index', [
            'nasabah' => $nasabah,
            'saldo' => (int) ($nasabah->dompet->saldo ?? 0),
            'daftarPencairan' => $daftarPencairan,
            'status' => $status,
            'minimumPencairan' => (int) config('sakubumi.minimum_pencairan', 10000),
        ]);
    }

    public function create(Request $request): View
    {
        $nasabah = $request->user()->nasabah()->with('dompet')->firstOrFail();

        return view('nasabah.pencairan.create', [
            'nasabah' => $nasabah,
            'saldo' => (int) ($nasabah->dompet->saldo ?? 0),
            'minimumPencairan' => (int) config('sakubumi.minimum_pencairan', 10000),
        ]);
    }

    public function store(AjukanPencairanRequest $request): RedirectResponse
    {
        $nasabah = $request->user()->nasabah()->firstOrFail();

        try {
            $pencairan = $this->pencairanService->ajukan(
                nasabah: $nasabah,
                data: $request->validated(),
                pelaku: $request->user()
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('nasabah.pencairan.show', $pencairan)
            ->with('success', 'Pengajuan pencairan ' . $pencairan->kode_pencairan . ' berhasil dikirim. Saldo telah ditahan menunggu verifikasi admin.');
    }

    public function show(Pencairan $pencairan): View
    {
        $this->authorize('view', $pencairan);
        $pencairan->load('pemroses');

        return view('nasabah.pencairan.show', [
            'pencairan' => $pencairan,
        ]);
    }
}
