<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KategoriSampah extends Model
{
    use HasFactory;

    protected $table = 'kategori_sampah';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'gambar',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function hargaSampah(): HasMany
    {
        return $this->hasMany(HargaSampah::class, 'kategori_sampah_id')
            ->orderByDesc('berlaku_mulai')
            ->orderByDesc('id');
    }

    public function hargaAktif(): HasOne
    {
        return $this->hasOne(HargaSampah::class, 'kategori_sampah_id')
            ->ofMany([
                'berlaku_mulai' => 'max',
                'id' => 'max',
            ], function ($query) {
                $query->where('berlaku_mulai', '<=', now());
            });
    }

    public function detailSetoran(): HasMany
    {
        return $this->hasMany(DetailSetoran::class, 'kategori_sampah_id');
    }
}
