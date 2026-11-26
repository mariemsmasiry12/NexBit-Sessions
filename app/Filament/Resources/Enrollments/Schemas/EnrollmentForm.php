<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label(__('الطالب'))
                    ->relationship(
                        name: 'student',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->where('role', Role::Student->value),
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabledOn('edit'),
                Select::make('course_id')
                    ->label(__('الكورس'))
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabledOn('edit'),
                Select::make('status')
                    ->label(__('الحالة'))
                    ->options([
                        'active' => __('نشط'),
                        'completed' => __('مكتمل'),
                        'cancelled' => __('ملغي'),
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}