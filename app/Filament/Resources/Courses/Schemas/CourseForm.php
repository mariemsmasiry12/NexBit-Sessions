<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label(__('عنوان الكورس'))
                    ->required()
                    ->maxLength(200)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, ?string $state, Set $set) {
                        if ($operation === 'create') {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),
                TextInput::make('slug')
                    ->label(__('الرابط (slug)'))
                    ->required()
                    ->maxLength(220)
                    ->unique(ignoreRecord: true),
                Select::make('instructor_id')
                    ->label(__('المدرّس'))
                    ->relationship(
                        name: 'instructor',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->where('role', Role::Teacher->value),
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('category_id')
                    ->label(__('التصنيف'))
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('track_id')
                    ->label(__('المسار'))
                    ->relationship('track', 'name')
                    ->searchable()
                    ->preload(),
                Textarea::make('description')
                    ->label(__('الوصف'))
                    ->columnSpanFull(),
                TextInput::make('thumbnail')
                    ->label(__('رابط الصورة')),
                TextInput::make('price')
                    ->label(__('السعر'))
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('EGP'),
                Select::make('level')
                    ->label(__('المستوى'))
                    ->options([
                        'beginner' => __('مبتدئ'),
                        'intermediate' => __('متوسط'),
                        'advanced' => __('متقدم'),
                    ])
                    ->default('beginner')
                    ->required(),
                Select::make('status')
                    ->label(__('الحالة'))
                    ->options([
                        'draft' => __('مسودة'),
                        'published' => __('منشور'),
                    ])
                    ->default('draft')
                    ->required(),
            ]);
    }
}