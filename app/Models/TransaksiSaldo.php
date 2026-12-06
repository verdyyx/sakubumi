<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TransaksiSaldo extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    public const JENIS_SETORAN = 'setoran';
    public const JENIS_PENCAIRAN = 'pencairan';
    public const JENIS_PENGEMBALIAN = 'pengembalian';
    public const JENIS_PENYESUAIAN = 'penyesuaian';

    protected $table = 'transaksi_saldo';

    protected $fillable = [
        'dompet_id',
        'jenis',
        'jumlah',
        'saldo_sebelum',
        'saldo_sesudah',
        'referensi_type',
        'referensi_id',
        'keterangan',
        'dibuat_oleh',
        'created_at',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'saldo_sebelum' => 'integer',
        'saldo_sesudah' => 'integer',
        'created_at' => 'datetime',
    ];

    public function dompet(): BelongsTo
    {
        return $this->belongsTo(Dompet::class, 'dompet_id');
    }

    public function referensi(): MorphTo
    {
        return $this->morphTo();
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
