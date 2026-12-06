<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PETUGAS = 'petugas';
    public const ROLE_NASABAH = 'nasabah';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function nasabah(): HasOne
    {
        return $this->hasOne(Nasabah::class, 'user_id');
    }

    public function hargaSampahDibuat(): HasMany
    {
        return $this->hasMany(HargaSampah::class, 'dibuat_oleh');
    }

    public function setoranDitimbang(): HasMany
    {
        return $this->hasMany(Setoran::class, 'petugas_id');
    }

    public function setoranDivalidasi(): HasMany
    {
        return $this->hasMany(Setoran::class, 'divalidasi_oleh');
    }

    public function transaksiSaldoDibuat(): HasMany
    {
        return $this->hasMany(TransaksiSaldo::class, 'dibuat_oleh');
    }

    public function pencairanDiproses(): HasMany
    {
        return $this->hasMany(Pencairan::class, 'diproses_oleh');
    }

    public function artikelDitulis(): HasMany
    {
        return $this->hasMany(ArtikelEdukasi::class, 'penulis_id');
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPetugas(): bool
    {
        return $this->role === self::ROLE_PETUGAS;
    }

    public function isNasabah(): bool
    {
        return $this->role === self::ROLE_NASABAH;
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_PETUGAS => 'petugas.dashboard',
            default => 'nasabah.dashboard',
        };
    }
}
