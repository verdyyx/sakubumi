<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pencairan extends Model
{
    use HasFactory;

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DIBAYAR = 'dibayar';
    public const STATUS_DITOLAK = 'ditolak';

    public const METODE_TRANSFER_BANK = 'transfer_bank';
    public const METODE_E_WALLET = 'e_wallet';
    public const METODE_TUNAI = 'tunai';

    protected $table = 'pencairan';

    protected $fillable = [
        'kode_pencairan',
        'nasabah_id',
        'jumlah',
        'metode',
        'nama_penyedia',
        'nomor_tujuan',
        'atas_nama',
        'status',
        'catatan_admin',
        'diproses_oleh',
        'diajukan_pada',
        'diproses_pada',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'diajukan_pada' => 'datetime',
        'diproses_pada' => 'datetime',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DIAJUKAN => 'Diajukan',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DIBAYAR => 'Dibayar',
            self::STATUS_DITOLAK => 'Ditolak',
            default => ucfirst((string) $this->status),
        };
    }

    public function labelMetode(): string
    {
        return match ($this->metode) {
            self::METODE_TRANSFER_BANK => 'Transfer Bank',
            self::METODE_E_WALLET => 'E-Wallet',
            self::METODE_TUNAI => 'Tunai',
            default => ucfirst((string) $this->metode),
        };
    }
}
