<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSetoran extends Model
{
    use HasFactory;

    protected $table = 'detail_setoran';

    protected $fillable = [
        'setoran_id',
        'kategori_sampah_id',
        'berat_perkiraan',
        'berat_aktual',
        'harga_per_kg',
        'subtotal',
    ];

    protected $casts = [
        'berat_perkiraan' => 'decimal:2',
        'berat_aktual' => 'decimal:2',
        'harga_per_kg' => 'integer',
        'subtotal' => 'integer',
    ];

    public function setoran(): BelongsTo
    {
        return $this->belongsTo(Setoran::class, 'setoran_id');
    }

    public function kategoriSampah(): BelongsTo
    {
        return $this->belongsTo(KategoriSampah::class, 'kategori_sampah_id');
    }
}
