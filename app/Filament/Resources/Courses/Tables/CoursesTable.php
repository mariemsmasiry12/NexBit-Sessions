<?php

namespace App\Filament\Resources\Courses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('العنوان'))
                    ->searchable()
                    ->limit(40),
                TextColumn::make('instructor.name')
                    ->label(__('المدرّس'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label(__('التصنيف'))
                    ->sortable(),
                TextColumn::make('track.name')
                    ->label(__('المسار'))
                    ->placeholder('-'),
                TextColumn::make('price')
                    ->label(__('السعر'))
                    ->money('EGP')
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('الحالة'))
                    ->badge()
                    ->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
                TextColumn::make('created_at')
                    ->label(__('تاريخ الإنشاء'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('الحالة'))
                    ->options(['draft' => __('مسودة'), 'published' => __('منشور')]),
                SelectFilter::make('category_id')
                    ->label(__('التصنيف'))
                    ->relationship('category', 'name'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}