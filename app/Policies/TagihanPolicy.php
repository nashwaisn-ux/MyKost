<?php

namespace App\Policies;

use App\Models\Tagihan;
use App\Models\User;

class TagihanPolicy
{
    // Admin boleh lihat semua, penghuni hanya tagihan miliknya
    public function view(User $user, Tagihan $tagihan): bool
    {
        return $user->isAdmin() || $tagihan->sewa->user_id === $user->id;
    }

    // Upload bukti: hanya pemilik, dan hanya saat status masih 'belum'
    public function upload(User $user, Tagihan $tagihan): bool
    {
        return $tagihan->sewa->user_id === $user->id && $tagihan->status === 'belum';
    }
}