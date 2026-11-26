<?php

namespace App\Filament\Resources\Reviews\Tables;

use App\Models\Review;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label(__('الطالب'))->searchable(),
                TextColumn::make('course.title')->label(__('الكورس'))->searchable()->limit(30),
                TextColumn::make('rating')
                    ->label(__('التقييم'))
                    ->formatStateUsing(fn ($state) => str_repeat('★', (int) $state) . str_repeat('☆', 5 - (int) $state))
                    ->sortable(),
                TextColumn::make('comment')
                    ->label(__('التعليق'))
                    ->limit(50)
                    ->tooltip(fn (Review $record) => $record->comment)
                    ->placeholder('-'),
                IconColumn::make('is_visible')->label(__('ظاهر'))->boolean(),
                TextColumn::make('created_at')->label(__('التاريخ'))->dateTime()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_visible')->label(__('الظهور')),
                SelectFilter::make('rating')
                    ->label(__('التقييم'))
                    ->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5']),
            ])
            ->recordActions([
                Action::make('toggleVisible')
                    ->label(fn (Review $record) => $record->is_visible ? __('إخفاء') : __('إظهار'))
                    ->icon(fn (Review $record) => $record->is_visible ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->action(fn (Review $record) => $record->forceFill(['is_visible' => ! $record->is_visible])->save()),
                DeleteAction::make()->label(__('حذف')),
            ])
            ->defaultSort('created_at', 'desc');
    }
}