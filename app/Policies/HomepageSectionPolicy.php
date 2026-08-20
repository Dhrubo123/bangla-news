<?php

namespace App\Policies;

use App\Models\HomepageSection;
use App\Models\User;

class HomepageSectionPolicy
{
    public function before(User $user, string $ability): ?bool { return $user->hasRole('Super Admin') ? true : null; }
    public function manage(User $user, HomepageSection $section = null): bool { return $user->hasRole('Editor'); }
}
