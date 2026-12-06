<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArtikelEdukasi extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_TERBIT = 'terbit';

    public const KATEGORI_LABELS = [
        'pemilahan' => 'Pemilahan',
        'pengolahan' => 'Pengolahan',
        'pengurangan' => 'Pengurangan',
        'daur_ulang' => 'Daur Ulang',
        'nilai_ekonomi' => 'Nilai Ekonomi',
        'lainnya' => 'Lainnya',
    ];

    protected $table = 'artikel_edukasi';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'gambar',
        'status',
        'penulis_id',
        'diterbitkan_pada',
    ];

    protected $casts = [
        'diterbitkan_pada' => 'datetime',
    ];

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }

    public function labelKategori(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? ucfirst((string) $this->kategori);
    }
}
