<?php

namespace Database\Seeders;

use App\Models\Dompet;
use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    /**
     * Password khusus akun demo pengembangan (jangan dipakai di produksi).
     */
    public const DEMO_PASSWORD = 'sakubumi123';

    public function run(): void
    {
        $passwordHash = Hash::make(self::DEMO_PASSWORD);

        User::firstOrCreate(
            ['email' => 'admin@sakubumi.id'],
            [
                'name' => 'Admin SAKUBUMI',
                'password' => $passwordHash,
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        $daftarPetugas = [
            ['name' => 'Raka Pratama', 'email' => 'petugas1@sakubumi.id'],
            ['name' => 'Nadia Kusuma', 'email' => 'petugas2@sakubumi.id'],
        ];

        foreach ($daftarPetugas as $petugas) {
            User::firstOrCreate(
                ['email' => $petugas['email']],
                [
                    'name' => $petugas['name'],
                    'password' => $passwordHash,
                    'role' => User::ROLE_PETUGAS,
                    'is_active' => true,
                ]
            );
        }

        $daftarNasabah = [
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@sakubumi.id',
                'kode_nasabah' => 'NSB-0001',
                'no_hp' => '081234567801',
                'alamat' => 'Jl. Melati No. 12, Kel. Sukamaju',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@sakubumi.id',
                'kode_nasabah' => 'NSB-0002',
                'no_hp' => '081234567802',
                'alamat' => 'Jl. Kenanga No. 8, Kel. Harapan Jaya',
            ],
            [
                'name' => 'Rina Wulandari',
                'email' => 'rina@sakubumi.id',
                'kode_nasabah' => 'NSB-0003',
                'no_hp' => '081234567803',
                'alamat' => 'Jl. Flamboyan No. 25, Kel. Mekar Sari',
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@sakubumi.id',
                'kode_nasabah' => 'NSB-0004',
                'no_hp' => '081234567804',
                'alamat' => 'Jl. Anggrek No. 3, Kel. Taman Baru',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@sakubumi.id',
                'kode_nasabah' => 'NSB-0005',
                'no_hp' => '081234567805',
                'alamat' => 'Jl. Cempaka No. 17, Kel. Bumi Asri',
            ],
        ];

        foreach ($daftarNasabah as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => $passwordHash,
                    'role' => User::ROLE_NASABAH,
                    'is_active' => true,
                ]
            );

            $nasabah = Nasabah::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'kode_nasabah' => $item['kode_nasabah'],
                    'no_hp' => $item['no_hp'],
                    'alamat' => $item['alamat'],
                ]
            );

            Dompet::firstOrCreate(
                ['nasabah_id' => $nasabah->id],
                ['saldo' => 0]
            );
        }
    }
}
