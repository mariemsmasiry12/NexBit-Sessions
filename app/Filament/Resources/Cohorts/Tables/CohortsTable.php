<?php

namespace App\Filament\Resources\Cohorts\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CohortsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('الدفعة'))->searchable()->sortable(),
                TextColumn::make('course.title')->label(__('الكورس'))->placeholder('-')->limit(30),
                TextColumn::make('teacher.name')->label(__('المدرّس'))->placeholder('-'),
                TextColumn::make('join_code')->label(__('كود الانضمام'))->copyable()->fontFamily('mono'),
                TextColumn::make('members_count')
                    ->label(__('الطلاب'))
                    ->counts('members')
                    ->formatStateUsing(fn ($state, $record) => $record->max_members
                        ? "{$state} / {$record->max_members}"
                        : $state),
                IconColumn::make('is_open')->label(__('مفتوحة'))->boolean(),
                TextColumn::make('starts_at')->label(__('البداية'))->date()->placeholder('-')->toggleable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}