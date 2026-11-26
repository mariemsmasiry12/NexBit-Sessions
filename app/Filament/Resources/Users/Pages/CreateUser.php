<?php

namespace App\Filament\Resources\Users\Pages;

use App\Enums\Role;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $role = Role::from($data['role']);
        unset($data['role']);

        // حماية على السيرفر مش بس في الفورم
        abort_if(
            in_array($role, [Role::Admin, Role::SuperAdmin], true) && ! auth()->user()->hasRole(Role::SuperAdmin),
            403,
        );

        $user = new User($data);
        $user->forceFill(['role' => $role->value])->save();

        return $user;
    }
}