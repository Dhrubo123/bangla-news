<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('Super Admin') ? true : null;
    }

    public function viewAny(User $user): bool { return false; }
    public function create(User $user): bool { return false; }
    public function update(User $user, User $member): bool { return false; }
    public function delete(User $user, User $member): bool { return false; }
    public function manageRoles(User $user): bool { return false; }
}
