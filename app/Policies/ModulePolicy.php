<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\User;

class ModulePolicy
{
    /**
     * الطالب: لازم مسجّل في الكورس والسيشن منشورة. المدرّس: كورسه هو بس. الأدمن والمرشد: أي موديول.
     * لو السيشن مش في مؤسسة المستخدم، $module->session بترجع null والنتيجة رفض.
     */
    public function view(User $actor, Module $module): bool
    {
        $session = $module->session;

        if (! $session) {
            return false;
        }

        if ($actor->hasRole(Role::Admin, Role::SuperAdmin, Role::Advisor)) {
            return true;
        }

        if ($actor->isTeacher()) {
            return $session->course?->instructor_id === $actor->id;
        }

        if ($actor->isStudent()) {
            return $session->isPublished()
                && Enrollment::where('student_id', $actor->id)->where('course_id', $session->course_id)->exists();
        }

        return false;
    }
}
