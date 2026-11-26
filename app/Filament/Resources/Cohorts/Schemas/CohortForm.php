<?php

namespace App\Filament\Resources\Cohorts\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class CohortForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('اسم الدفعة'))
                    ->required()
                    ->maxLength(255),
                Select::make('course_id')
                    ->label(__('الكورس'))
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload(),
                Select::make('teacher_id')
                    ->label(__('المدرّس'))
                    ->relationship(
                        name: 'teacher',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->where('role', Role::Teacher->value),
                    )
                    ->searchable()
                    ->preload(),
                TextInput::make('max_members')
                    ->label(__('الحد الأقصى للطلاب'))
                    ->numeric()
                    ->minValue(1)
                    ->helperText(__('سيبيه فاضي لو مفيش حد أقصى.')),
                DateTimePicker::make('starts_at')->label(__('تاريخ البداية')),
                DateTimePicker::make('ends_at')
                    ->label(__('تاريخ النهاية'))
                    ->after('starts_at'),
                Toggle::make('is_open')
                    ->label(__('مفتوحة للانضمام'))
                    ->default(true),
            ]);
    }
}