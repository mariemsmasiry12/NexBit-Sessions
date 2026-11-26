<?php

namespace App\Policies;

use App\Models\User;
use App\Enums\Role;
class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->is($target) || $actor->isAdmin();
    }

    public function create(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function update(User $actor, User $target): bool
{
    if ($actor->is($target)) {
        return true;
    }

    if (! $actor->isAdmin()) {
        return false;
    }

    return ! $target->isAdmin()
        || $actor->hasRole(Role::SuperAdmin);
}

    /** تغيير الدور للأدمن بس، ومحدش يغيّر دور نفسه */
    public function changeRole(User $actor, User $target): bool
    {
        return $actor->isAdmin() && ! $actor->is($target);
    }
}
