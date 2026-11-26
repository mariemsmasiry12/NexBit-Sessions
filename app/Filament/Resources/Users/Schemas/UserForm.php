<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('الاسم'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label(__('الإيميل'))
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label(__('كلمة المرور'))
                    ->password()
                    ->revealable()
                    ->minLength(8)
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->helperText(fn (string $operation) => $operation === 'edit' ? __('سيبيها فاضية لو مش عايزة تغيّريها.') : null),
                // الدور بيتحدد عند الإنشاء بس. التغيير بعد كده من زر "تغيير الدور" في الجدول.
                Select::make('role')
                    ->label(__('الدور'))
                    ->options(fn () => self::assignableRoles())
                    ->default(Role::Student->value)
                    ->required()
                    ->visibleOn('create'),
            ]);
    }

    /** الأدمن العادي ما يقدرش ينشئ أدمن، السوبر أدمن بس. */
    public static function assignableRoles(): array
    {
        $actor = auth()->user();

        return collect(Role::cases())
            ->reject(fn (Role $r) => in_array($r, [Role::Admin, Role::SuperAdmin], true) && ! $actor?->hasRole(Role::SuperAdmin))
            ->mapWithKeys(fn (Role $r) => [$r->value => $r->label()])
            ->all();
    }
}