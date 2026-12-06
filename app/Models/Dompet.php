<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dompet extends Model
{
    use HasFactory;

    protected $table = 'dompet';

    protected $fillable = [
        'nasabah_id',
        'saldo',
    ];

    protected $casts = [
        'saldo' => 'integer',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }

    public function transaksiSaldo(): HasMany
    {
        return $this->hasMany(TransaksiSaldo::class, 'dompet_id');
    }
}
