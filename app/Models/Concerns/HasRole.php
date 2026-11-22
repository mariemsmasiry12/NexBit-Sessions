<?php

namespace App\Models\Concerns;

use App\Enums\Role;

trait HasRole
{
    public function roleEnum(): Role
    {
        return Role::tryFrom((string) $this->role) ?? Role::Student;
    }

    public function hasRole(Role ...$roles): bool
    {
        return in_array($this->roleEnum(), $roles, true);
    }

    public function isStudent(): bool
    {
        return $this->hasRole(Role::Student);
    }

    public function isTeacher(): bool
    {
        return $this->hasRole(Role::Teacher);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::Admin, Role::SuperAdmin);
    }
}
