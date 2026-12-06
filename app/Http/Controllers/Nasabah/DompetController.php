<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\TransaksiSaldo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DompetController extends Controller
{
    public function index(Request $request): View
    {
        $nasabah = $request->user()->nasabah()->with('dompet')->firstOrFail();
        $dompet = $nasabah->dompet;

        $jenis = $request->string('jenis')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $riwayatTransaksi = TransaksiSaldo::query()
            ->where('dompet_id', $dompet->id)
            ->when($jenis !== '', fn ($q) => $q->where('jenis', $jenis))
            ->when($dari !== '', fn ($q) => $q->whereDate('created_at', '>=', $dari))
            ->when($sampai !== '', fn ($q) => $q->whereDate('created_at', '<=', $sampai))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('nasabah.dompet.index', [
            'nasabah' => $nasabah,
            'dompet' => $dompet,
            'riwayatTransaksi' => $riwayatTransaksi,
            'jenis' => $jenis,
            'dari' => $dari,
            'sampai' => $sampai,
        ]);
    }
}
