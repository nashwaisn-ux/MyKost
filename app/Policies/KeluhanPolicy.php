<?php

namespace App\Policies;

use App\Models\Keluhan;
use App\Models\User;

class KeluhanPolicy
{
    // Admin boleh lihat semua, penghuni hanya keluhan miliknya
    public function view(User $user, Keluhan $keluhan): bool
    {
        return $user->isAdmin() || $keluhan->user_id === $user->id;
    }
}