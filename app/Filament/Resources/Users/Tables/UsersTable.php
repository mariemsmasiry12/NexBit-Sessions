<?php

namespace App\Filament\Resources\Users\Tables;

use App\Actions\ChangeUserRole;
use App\Enums\Role;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\AuthorizationException;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('الاسم'))->searchable()->sortable(),
                TextColumn::make('email')->label(__('الإيميل'))->searchable(),
                TextColumn::make('role')
                    ->label(__('الدور'))
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => Role::tryFrom((string) $state)?->label() ?? $state),
                TextColumn::make('created_at')
                    ->label(__('تاريخ التسجيل'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label(__('الدور'))
                    ->options(collect(Role::cases())->mapWithKeys(fn (Role $r) => [$r->value => $r->label()])->all()),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('changeRole')
                    ->label(__('تغيير الدور'))
                    ->icon('heroicon-o-arrow-path')
                    ->visible(fn (User $record) => auth()->user()?->can('changeRole', $record))
                    ->schema([
                        Select::make('role')
                            ->label(__('الدور الجديد'))
                            ->options(fn () => UserForm::assignableRoles())
                            ->required(),
                    ])
                    ->action(function (User $record, array $data) {
                        try {
                            app(ChangeUserRole::class)->handle(auth()->user(), $record, Role::from($data['role']));
                            Notification::make()->title(__('تم تغيير الدور'))->success()->send();
                        } catch (AuthorizationException $e) {
                            Notification::make()->title($e->getMessage())->danger()->send();
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}