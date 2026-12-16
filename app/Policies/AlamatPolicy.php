<?php

namespace App\Policies;

use App\Models\Alamat;
use App\Models\User;

class AlamatPolicy
{
    public function update(User $user, Alamat $alamat): bool
    {
        return $alamat->user_id === $user->id;
    }

    public function delete(User $user, Alamat $alamat): bool
    {
        return $alamat->user_id === $user->id;
    }
}
