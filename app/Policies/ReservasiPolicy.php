<?php

namespace App\Policies;

use App\Models\Reservasi;
use App\Models\User;

class ReservasiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Reservasi $reservasi): bool
    {
        return $user->role === 'admin' || $this->batalkan($user, $reservasi);
    }

    public function batalkan(User $user, Reservasi $reservasi): bool
    {
        return $user->role === 'pelanggan' && $user->id === $reservasi->pelanggan_id;
    }
}
