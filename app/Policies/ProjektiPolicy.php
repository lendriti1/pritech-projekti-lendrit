<?php

namespace App\Policies;

use App\Models\Projekti;
use App\Models\User;

class ProjektiPolicy
{
    public function update(User $user, Projekti $projekti): bool
    {
        return $user->id === $projekti->user_id;
    }

    public function delete(User $user, Projekti $projekti): bool
    {
        return $user->id === $projekti->user_id;
    }
}