<?php

namespace App\Filament\Resources\Cohorts\RelationManagers;

use App\Enums\Role;
use App\Models\Cohort;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MembersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
{
    return __('الطلاب');
}

    // الصلاحية من الدفعة نفسها مش من UserPolicy
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return (bool) auth()->user()?->can('update', $ownerRecord);
    }

    protected function canAttach(): bool
    {
        return (bool) auth()->user()?->can('update', $this->getOwnerRecord());
    }

    protected function canDetach(Model $record): bool
    {
        return $this->canAttach();
    }

    protected function canDetachAny(): bool
    {
        return $this->canAttach();
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label(__('الاسم'))->searchable(),
                TextColumn::make('email')->label(__('الإيميل'))->searchable(),
                TextColumn::make('joined_at')->label(__('تاريخ الانضمام'))->dateTime(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label(__('إضافة طالب'))
                    ->preloadRecordSelect()
                    ->recordSelectSearchColumns(['name', 'email'])
                    ->recordSelectOptionsQuery(fn (Builder $query) => $query->where('role', Role::Student->value))
                    ->before(function (AttachAction $action) {
                        /** @var Cohort $cohort */
                        $cohort = $this->getOwnerRecord();

                        if ($cohort->isFull()) {
                            Notification::make()->title(__('الدفعة وصلت للحد الأقصى'))->danger()->send();
                            $action->halt();
                        }
                    }),
            ])
            ->recordActions([
                DetachAction::make()->label(__('إزالة')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make()->label(__('إزالة المحدد')),
                ]),
            ]);
    }
}