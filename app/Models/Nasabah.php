<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Nasabah extends Model
{
    use HasFactory;

    protected $table = 'nasabah';

    protected $fillable = [
        'user_id',
        'kode_nasabah',
        'no_hp',
        'alamat',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dompet(): HasOne
    {
        return $this->hasOne(Dompet::class, 'nasabah_id');
    }

    public function setoran(): HasMany
    {
        return $this->hasMany(Setoran::class, 'nasabah_id');
    }

    public function pencairan(): HasMany
    {
        return $this->hasMany(Pencairan::class, 'nasabah_id');
    }

    public static function generateKodeNasabah(): string
    {
        $lastId = (int) static::max('id') + 1;

        return 'NSB-' . str_pad((string) $lastId, 4, '0', STR_PAD_LEFT);
    }
}
