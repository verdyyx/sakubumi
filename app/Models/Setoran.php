<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setoran extends Model
{
    use HasFactory;

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DITIMBANG = 'ditimbang';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $table = 'setoran';

    protected $fillable = [
        'kode_setoran',
        'nasabah_id',
        'status',
        'catatan_nasabah',
        'catatan_petugas',
        'alasan_penolakan',
        'petugas_id',
        'divalidasi_oleh',
        'diajukan_pada',
        'ditimbang_pada',
        'divalidasi_pada',
        'total_nilai',
        'total_berat_aktual',
    ];

    protected $casts = [
        'diajukan_pada' => 'datetime',
        'ditimbang_pada' => 'datetime',
        'divalidasi_pada' => 'datetime',
        'total_nilai' => 'integer',
        'total_berat_aktual' => 'decimal:2',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'divalidasi_oleh');
    }

    public function detailSetoran(): HasMany
    {
        return $this->hasMany(DetailSetoran::class, 'setoran_id');
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DIAJUKAN => 'Diajukan',
            self::STATUS_DITIMBANG => 'Ditimbang',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }
}
