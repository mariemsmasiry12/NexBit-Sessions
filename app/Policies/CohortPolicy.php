<?php

namespace App\Policies;

use App\Models\Cohort;
use App\Models\User;

class CohortPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isTeacher() || $actor->isAdmin();
    }

    public function view(User $actor, Cohort $cohort): bool
    {
        return $actor->isAdmin()
            || $actor->id === $cohort->teacher_id
            || $cohort->members()->whereKey($actor->id)->exists();
    }

    /** المدرّس يعدّل كوهورتاته هو بس، والأدمن يعدّل أي كوهورت */
    public function update(User $actor, Cohort $cohort): bool
    {
        return $actor->isAdmin() || ($actor->isTeacher() && $actor->id === $cohort->teacher_id);
    }

public function create(User $actor): bool
{
    return $actor->isAdmin();
}

}
