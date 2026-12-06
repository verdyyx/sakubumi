<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HargaSampahRequest;
use App\Http\Requests\Admin\KategoriRequest;
use App\Models\HargaSampah;
use App\Models\KategoriSampah;
use App\Services\ActivityLogService;
use App\Services\ImageService;
use App\Support\Format;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriSampahController extends Controller
{
    public function __construct(
        private readonly ImageService $imageService,
        private readonly ActivityLogService $activityLog
    ) {
    }

    public function index(Request $request): View
    {
        $cari = trim($request->string('cari')->toString());
        $status = $request->string('status')->toString();

        $daftarKategori = KategoriSampah::query()
            ->with('hargaAktif')
            ->withCount('hargaSampah')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%');
            })
            ->when($status === 'aktif', fn ($q) => $q->where('is_aktif', true))
            ->when($status === 'nonaktif', fn ($q) => $q->where('is_aktif', false))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', [
            'daftarKategori' => $daftarKategori,
            'cari' => $cari,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.kategori.create');
    }

    public function store(KategoriRequest $request): RedirectResponse
    {
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $this->imageService->simpanGambar($request->file('gambar'), 'kategori');
        }

        $kategori = DB::transaction(function () use ($request, $gambarPath) {
            $nama = trim($request->string('nama')->toString());
            $kategori = KategoriSampah::create([
                'nama' => $nama,
                'slug' => $this->buatSlugUnik($nama),
                'deskripsi' => $request->filled('deskripsi') ? trim($request->string('deskripsi')->toString()) : null,
                'gambar' => $gambarPath,
                'is_aktif' => $request->boolean('is_aktif', true),
            ]);

            $berlakuMulai = $request->filled('berlaku_mulai')
                ? Carbon::parse($request->input('berlaku_mulai'))
                : now();

            $harga = HargaSampah::create([
                'kategori_sampah_id' => $kategori->id,
                'harga_per_kg' => (int) $request->input('harga_per_kg'),
                'berlaku_mulai' => $berlakuMulai,
                'dibuat_oleh' => $request->user()->id,
            ]);

            $this->activityLog->catat(
                aksi: 'tambah_kategori',
                deskripsi: 'Menambahkan kategori "' . $kategori->nama . '" dengan harga awal ' . Format::rupiah($harga->harga_per_kg) . '/kg.',
                target: $kategori,
                dataBaru: [
                    'nama' => $kategori->nama,
                    'harga_per_kg' => $harga->harga_per_kg,
                    'berlaku_mulai' => $berlakuMulai->toDateTimeString(),
                ]
            );

            return $kategori;
        });

        return redirect()->route('admin.kategori.show', $kategori)
            ->with('success', 'Kategori sampah dan harga awal berhasil ditambahkan.');
    }

    public function show(KategoriSampah $kategori): View
    {
        $kategori->load('hargaAktif');
        $riwayatHarga = $kategori->hargaSampah()
            ->with('pembuat')
            ->paginate(10);

        return view('admin.kategori.show', [
            'kategori' => $kategori,
            'riwayatHarga' => $riwayatHarga,
        ]);
    }

    public function edit(KategoriSampah $kategori): View
    {
        return view('admin.kategori.edit', [
            'kategori' => $kategori,
        ]);
    }

    public function update(KategoriRequest $request, KategoriSampah $kategori): RedirectResponse
    {
        $gambarLama = $kategori->gambar;
        $gambarBaru = $gambarLama;

        if ($request->boolean('hapus_gambar') && ! $request->hasFile('gambar')) {
            $this->imageService->hapusGambar($gambarLama);
            $gambarBaru = null;
        }

        if ($request->hasFile('gambar')) {
            $gambarBaru = $this->imageService->simpanGambar($request->file('gambar'), 'kategori');
            $this->imageService->hapusGambar($gambarLama);
        }

        $dataLama = [
            'nama' => $kategori->nama,
            'is_aktif' => $kategori->is_aktif,
        ];

        $kategori->update([
            'nama' => trim($request->string('nama')->toString()),
            'deskripsi' => $request->filled('deskripsi') ? trim($request->string('deskripsi')->toString()) : null,
            'gambar' => $gambarBaru,
            'is_aktif' => $request->boolean('is_aktif'),
        ]);

        $this->activityLog->catat(
            aksi: 'ubah_kategori',
            deskripsi: 'Memperbarui data kategori "' . $kategori->nama . '".',
            target: $kategori,
            dataLama: $dataLama,
            dataBaru: [
                'nama' => $kategori->nama,
                'is_aktif' => $kategori->is_aktif,
            ]
        );

        return redirect()->route('admin.kategori.show', $kategori)
            ->with('success', 'Data kategori sampah berhasil diperbarui.');
    }

    public function destroy(KategoriSampah $kategori): RedirectResponse
    {
        if ($kategori->detailSetoran()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah dipakai pada transaksi setoran. Nonaktifkan kategori jika tidak lagi digunakan.');
        }

        $namaKategori = $kategori->nama;
        $gambar = $kategori->gambar;

        DB::transaction(function () use ($kategori, $namaKategori) {
            $kategori->hargaSampah()->delete();
            $kategori->delete();

            $this->activityLog->catat(
                aksi: 'hapus_kategori',
                deskripsi: 'Menghapus kategori sampah "' . $namaKategori . '".',
                dataLama: ['nama' => $namaKategori]
            );
        });

        $this->imageService->hapusGambar($gambar);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori sampah "' . $namaKategori . '" berhasil dihapus.');
    }

    public function simpanHarga(HargaSampahRequest $request, KategoriSampah $kategori): RedirectResponse
    {
        $hargaSebelumnya = $kategori->hargaAktif()->first();
        $berlakuMulai = $request->filled('berlaku_mulai')
            ? Carbon::parse($request->input('berlaku_mulai'))
            : now();

        $hargaBaru = DB::transaction(function () use ($request, $kategori, $hargaSebelumnya, $berlakuMulai) {
            $harga = HargaSampah::create([
                'kategori_sampah_id' => $kategori->id,
                'harga_per_kg' => (int) $request->input('harga_per_kg'),
                'berlaku_mulai' => $berlakuMulai,
                'dibuat_oleh' => $request->user()->id,
            ]);

            $this->activityLog->catat(
                aksi: 'ubah_harga',
                deskripsi: 'Menetapkan harga baru untuk "' . $kategori->nama . '" menjadi ' . Format::rupiah($harga->harga_per_kg) . '/kg.',
                target: $kategori,
                dataLama: $hargaSebelumnya ? [
                    'harga_per_kg' => $hargaSebelumnya->harga_per_kg,
                    'berlaku_mulai' => $hargaSebelumnya->berlaku_mulai->toDateTimeString(),
                ] : null,
                dataBaru: [
                    'harga_per_kg' => $harga->harga_per_kg,
                    'berlaku_mulai' => $harga->berlaku_mulai->toDateTimeString(),
                ]
            );

            return $harga;
        });

        $pesan = $berlakuMulai->isFuture()
            ? 'Harga baru ' . Format::rupiah($hargaBaru->harga_per_kg) . '/kg dijadwalkan mulai ' . $berlakuMulai->translatedFormat('d M Y H:i') . '.'
            : 'Harga aktif "' . $kategori->nama . '" berhasil diperbarui menjadi ' . Format::rupiah($hargaBaru->harga_per_kg) . '/kg.';

        return redirect()->route('admin.kategori.show', $kategori)
            ->with('success', $pesan);
    }

    private function buatSlugUnik(string $nama): string
    {
        $slugDasar = Str::slug($nama) ?: 'kategori';
        $slug = $slugDasar;
        $counter = 2;

        while (KategoriSampah::where('slug', $slug)->exists()) {
            $slug = $slugDasar . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
