<?php

namespace App\Policies;

use App\Models\Pencairan;
use App\Models\User;

class PencairanPolicy
{
    public function view(User $user, Pencairan $pencairan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isNasabah() && $user->nasabah?->id === $pencairan->nasabah_id;
    }
}
