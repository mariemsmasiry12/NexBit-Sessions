<?php

namespace App\Filament\Resources\Tracks\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TracksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->label(__('الترتيب'))->sortable(),
                TextColumn::make('name')->label(__('الاسم'))->searchable(),
                TextColumn::make('courses_count')->label(__('عدد الكورسات'))->counts('courses'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('sort_order');
    }
}