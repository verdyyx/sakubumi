<?php

namespace Database\Seeders;

use App\Models\HargaSampah;
use App\Models\KategoriSampah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriHargaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $daftarKategori = [
            [
                'nama' => 'Plastik',
                'deskripsi' => 'Botol plastik PET bersih, gelas plastik, jerigen, dan kemasan plastik keras yang telah dipilah.',
                'harga_lama' => 2500,
                'harga_baru' => 3000,
            ],
            [
                'nama' => 'Kertas dan Kardus',
                'deskripsi' => 'Kardus kering tidak berminyak, koran bekas, buku tulis, dan kertas HVS layak daur ulang.',
                'harga_lama' => 2000,
                'harga_baru' => 2200,
            ],
            [
                'nama' => 'Logam',
                'deskripsi' => 'Kaleng minuman aluminium, besi tua bersih, tutup botol logam, dan tembaga bekas.',
                'harga_lama' => 8000,
                'harga_baru' => 8500,
            ],
            [
                'nama' => 'Botol Kaca',
                'deskripsi' => 'Botol kaca sirup, kecap, atau minuman dalam kondisi utuh dan sudah dibilas bersih.',
                'harga_lama' => 1200,
                'harga_baru' => 1500,
            ],
            [
                'nama' => 'Lainnya',
                'deskripsi' => 'Sampah anorganik terpilah lainnya seperti minyak jelantah kemasan tertutup atau elektronik kecil.',
                'harga_lama' => 800,
                'harga_baru' => 1000,
            ],
        ];

        foreach ($daftarKategori as $item) {
            $slug = Str::slug($item['nama']);
            $kategori = KategoriSampah::firstOrCreate(
                ['slug' => $slug],
                [
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'is_aktif' => true,
                ]
            );

            if ($kategori->hargaSampah()->count() === 0) {
                HargaSampah::create([
                    'kategori_sampah_id' => $kategori->id,
                    'harga_per_kg' => $item['harga_lama'],
                    'berlaku_mulai' => now()->subDays(30),
                    'dibuat_oleh' => $admin->id,
                ]);

                HargaSampah::create([
                    'kategori_sampah_id' => $kategori->id,
                    'harga_per_kg' => $item['harga_baru'],
                    'berlaku_mulai' => now()->subDays(7),
                    'dibuat_oleh' => $admin->id,
                ]);
            }
        }
    }
}
