<?php

namespace App\Policies;

use App\Models\Komplain;
use App\Models\User;

class KomplainPolicy
{
    public function view(User $user, Komplain $komplain): bool
    {
        return $komplain->pesanan->user_id === $user->id;
    }
}
