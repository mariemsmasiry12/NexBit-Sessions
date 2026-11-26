<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('الاسم'))
                    ->required()
                    ->maxLength(150)
                    ->unique(ignoreRecord: true)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, ?string $state, Set $set) {
                        if ($operation === 'create') {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),
                TextInput::make('slug')
                    ->label(__('الرابط (slug)'))
                    ->required()
                    ->maxLength(180)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->label(__('الوصف'))
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label(__('مفعّل'))
                    ->default(true),
            ]);
    }
}