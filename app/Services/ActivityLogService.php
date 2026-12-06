<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public function catat(
        string $aksi,
        string $deskripsi,
        ?Model $target = null,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        ?int $userId = null
    ): LogAktivitas {
        return LogAktivitas::create([
            'user_id' => $userId ?? Auth::id(),
            'aksi' => $aksi,
            'target_type' => $target ? $target->getMorphClass() : null,
            'target_id' => $target?->getKey(),
            'deskripsi' => $deskripsi,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
