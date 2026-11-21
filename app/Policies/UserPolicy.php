<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function view(User $actor, User $target): bool
    {
        return $actor->is($target) || $actor->isAdmin();
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->is($target) || $actor->isAdmin();
    }

    /** تغيير الدور للأدمن بس، ومحدش يغيّر دور نفسه */
    public function changeRole(User $actor, User $target): bool
    {
        return $actor->isAdmin() && ! $actor->is($target);
    }
}
