<?php

namespace App\Policies;

use App\Models\Setoran;
use App\Models\User;

class SetoranPolicy
{
    public function view(User $user, Setoran $setoran): bool
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return true;
        }

        return $user->isNasabah() && $user->nasabah?->id === $setoran->nasabah_id;
    }

    public function cancel(User $user, Setoran $setoran): bool
    {
        return $user->isNasabah()
            && $user->nasabah?->id === $setoran->nasabah_id
            && $setoran->status === Setoran::STATUS_DIAJUKAN;
    }

    public function weigh(User $user, Setoran $setoran): bool
    {
        return $user->isPetugas()
            && in_array($setoran->status, [Setoran::STATUS_DIAJUKAN, Setoran::STATUS_DITIMBANG], true);
    }

    public function validate(User $user, Setoran $setoran): bool
    {
        return ($user->isAdmin() || $user->isPetugas())
            && $setoran->status === Setoran::STATUS_DITIMBANG;
    }

    public function reject(User $user, Setoran $setoran): bool
    {
        return ($user->isAdmin() || $user->isPetugas())
            && in_array($setoran->status, [Setoran::STATUS_DIAJUKAN, Setoran::STATUS_DITIMBANG], true);
    }
}
