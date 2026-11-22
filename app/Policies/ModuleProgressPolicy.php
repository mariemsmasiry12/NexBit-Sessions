<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Cohort;
use App\Models\ModuleProgress;
use App\Models\User;

class ModuleProgressPolicy
{
    /** الطالب يشوف تقدّمه بس. المدرّس يشوف تقدّم طلبة كوهورتاته. الأدمن والمرشد يشوفوا الكل. */
    public function view(User $actor, ModuleProgress $progress): bool
    {
        if ($actor->id === $progress->user_id || $actor->hasRole(Role::Admin, Role::SuperAdmin, Role::Advisor)) {
            return true;
        }

        return $actor->isTeacher() && Cohort::where('teacher_id', $actor->id)
            ->whereHas('members', fn ($q) => $q->whereKey($progress->user_id))
            ->exists();
    }

    /** التحديث (موضع الفيديو والنسبة) لصاحب التقدّم بس */
    public function update(User $actor, ModuleProgress $progress): bool
    {
        return $actor->id === $progress->user_id;
    }
}
