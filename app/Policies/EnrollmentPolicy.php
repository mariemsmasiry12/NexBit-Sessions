<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function view(User $actor, Enrollment $enrollment): bool
    {
        return $actor->id === $enrollment->student_id
            || $actor->hasRole(Role::Admin, Role::SuperAdmin, Role::Advisor)
            || ($actor->isTeacher() && $actor->id === $enrollment->course?->instructor_id);
    }

    public function update(User $actor, Enrollment $enrollment): bool
    {
        return $actor->isAdmin();
    }

public function viewAny(User $actor): bool
{
    return $actor->isAdmin();
}

public function create(User $actor): bool
{
    return $actor->isAdmin();
}

}
