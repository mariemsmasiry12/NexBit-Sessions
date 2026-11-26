<?php

namespace App\Filament\Resources\Certificates\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CertificatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('certificate_number')->label(__('رقم الشهادة'))->searchable()->copyable()->fontFamily('mono'),
                TextColumn::make('student.name')->label(__('الطالب'))->searchable(),
                TextColumn::make('course.title')->label(__('الكورس'))->searchable()->limit(30),
                TextColumn::make('issued_at')->label(__('تاريخ الإصدار'))->date()->sortable(),
                TextColumn::make('certificate_url')
                    ->label(__('الرابط'))
                    ->state(fn ($record) => $record->certificate_url ? __('فتح') : null)
                    ->url(fn ($record) => $record->certificate_url, shouldOpenInNewTab: true)
                    ->placeholder('-'),
            ])
            ->defaultSort('issued_at', 'desc');
    }
}