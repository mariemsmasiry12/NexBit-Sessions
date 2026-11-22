<?php

namespace App\Actions;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;

/** الطريقة الوحيدة المعتمدة لتغيير دور مستخدم. التسجيل في audit_logs أوتوماتيك. */
class ChangeUserRole
{
    public function handle(User $actor, User $target, Role $role): User
    {
        Gate::forUser($actor)->authorize('changeRole', $target);

        $touchesAdmins = in_array($role, [Role::Admin, Role::SuperAdmin], true)
            || $target->hasRole(Role::Admin, Role::SuperAdmin);

        if ($touchesAdmins && ! $actor->hasRole(Role::SuperAdmin)) {
            throw new AuthorizationException('السوبر أدمن بس هو اللي يدّي أو يشيل صلاحية الأدمن.');
        }

        $target->forceFill(['role' => $role->value])->save();

        return $target;
    }
}
