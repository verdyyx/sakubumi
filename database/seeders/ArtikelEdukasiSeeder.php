<?php

namespace Database\Seeders;

use App\Models\ArtikelEdukasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArtikelEdukasiSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $daftarArtikel = [
            [
                'judul' => 'Panduan Praktis Memilah Sampah Rumah Tangga dalam 3 Wadah',
                'kategori' => 'pemilahan',
                'ringkasan' => 'Cara sederhana memisahkan sampah organik, anorganik bernilai ekonomi, dan residu langsung dari dapur.',
                'isi' => "Memilah sampah tidak harus rumit. Cukup siapkan tiga wadah berbeda di rumah: wadah hijau untuk sisa makanan dan daun (organik), wadah kuning untuk plastik, kertas, logam, serta kaca bersih (anorganik bernilai), dan wadah abu-abu untuk residu seperti tisu atau popok.\n\nPastikan sampah anorganik seperti botol plastik dan kardus dalam keadaan kering dan bersih sebelum disetorkan ke bank sampah SAKUBUMI agar nilainya tetap optimal dan tidak menimbulkan bau.",
                'hari_lalu' => 14,
            ],
            [
                'judul' => 'Mengubah Sampah Organik Dapur Menjadi Kompos Subur',
                'kategori' => 'pengolahan',
                'ringkasan' => 'Langkah mudah mengolah sisa sayur dan buah di rumah menggunakan komposter sederhana tanpa bau menyengat.',
                'isi' => "Lebih dari separuh sampah rumah tangga berasal dari bahan organik. Daripada berakhir di TPA, sisa sayur, kulit buah, dan ampas kopi dapat diolah menjadi kompos.\n\nSeimbangkan bahan hijau (sisa dapur basah) dengan bahan cokelat (daun kering atau serbuk gergaji), jaga kelembapan, dan aduk seminggu sekali. Dalam 4 hingga 6 minggu, kompos siap menyuburkan tanaman pekarangan Anda.",
                'hari_lalu' => 11,
            ],
            [
                'judul' => 'Kebiasaan Minim Sampah: Langkah Kecil Berdampak Besar',
                'kategori' => 'pengurangan',
                'ringkasan' => 'Lima kebiasaan harian untuk menekan produksi sampah plastik sekali pakai di lingkungan keluarga.',
                'isi' => "Pengelolaan terbaik dimulai dari pengurangan di sumbernya. Membawa tas belanja kain, memakai botol minum isi ulang, memilih produk isi ulang (refill), serta menolak alat makan plastik sekali pakai mampu memangkas timbulan sampah harian hingga 40 persen.\n\nDengan menggabungkan pengurangan sampah dan penyetoran rutin di SAKUBUMI, keluarga ikut menjaga bumi sekaligus menghemat pengeluaran.",
                'hari_lalu' => 9,
            ],
            [
                'judul' => 'Mengenal Jenis Plastik yang Paling Laku Didaur Ulang',
                'kategori' => 'daur_ulang',
                'ringkasan' => 'Memahami kode daur ulang plastik PET, HDPE, dan PP agar proses pemilahan lebih cepat dan tepat.',
                'isi' => "Tidak semua plastik memiliki nilai daur ulang yang sama. Plastik berkode 1 (PET) seperti botol air mineral, kode 2 (HDPE) seperti botol sampo dan jerigen, serta kode 5 (PP) seperti gelas kemasan minuman merupakan jenis yang paling dicari industri daur ulang.\n\nLepaskan label kertas bila memungkinkan, remas botol untuk menghemat ruang penyimpanan, dan pisahkan tutup botolnya sebelum ditimbang.",
                'hari_lalu' => 6,
            ],
            [
                'judul' => 'Dari Tempat Sampah ke Dompet Digital: Nilai Ekonomi Sampah Terpilah',
                'kategori' => 'nilai_ekonomi',
                'ringkasan' => 'Simulasi potensi tabungan bulanan keluarga dari menyetor plastik, kardus, dan logam secara rutin.',
                'isi' => "Sampah anorganik yang sering dianggap tidak berguna ternyata menyimpan nilai ekonomi nyata. Sebagai gambaran, mengumpulkan 6 kg botol plastik, 8 kg kardus bekas, dan 2 kg kaleng aluminium dalam sebulan dapat menghasilkan tabungan puluhan ribu rupiah.\n\nDi SAKUBUMI, setiap kilogram hasil penimbangan aktual tercatat transparan di buku besar saldo dan dapat dicairkan kapan saja setelah mencapai batas minimum.",
                'hari_lalu' => 4,
            ],
            [
                'judul' => 'Tips Menjaga Kebersihan Titik Kumpul Sampah Komunitas',
                'kategori' => 'lainnya',
                'ringkasan' => 'Standar kebersihan sederhana agar aktivitas bank sampah di lingkungan RT/RW tetap nyaman dan higienis.',
                'isi' => "Kebersihan area penimbangan menjadi kunci agar kegiatan bank sampah disambut baik oleh seluruh warga. Biasakan membilas wadah bekas makanan atau minuman sebelum disimpan, gunakan karung terpisah per kategori, dan jadwalkan penyetoran berkala agar tidak menumpuk terlalu lama di rumah.",
                'hari_lalu' => 2,
            ],
        ];

        foreach ($daftarArtikel as $item) {
            $slug = Str::slug($item['judul']);
            ArtikelEdukasi::firstOrCreate(
                ['slug' => $slug],
                [
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'ringkasan' => $item['ringkasan'],
                    'isi' => $item['isi'],
                    'status' => ArtikelEdukasi::STATUS_TERBIT,
                    'penulis_id' => $admin->id,
                    'diterbitkan_pada' => now()->subDays($item['hari_lalu']),
                ]
            );
        }
    }
}
