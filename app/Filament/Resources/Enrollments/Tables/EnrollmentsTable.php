<?php

namespace App\Filament\Resources\Enrollments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Actions\IssueCertificate;
use App\Models\Certificate;
use App\Models\Enrollment;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Auth\Access\AuthorizationException;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label(__('الطالب'))->searchable()->sortable(),
                TextColumn::make('course.title')->label(__('الكورس'))->searchable()->limit(35),
                TextColumn::make('status')
                    ->label(__('الحالة'))
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'active' => __('نشط'),
                        'completed' => __('مكتمل'),
                        'cancelled' => __('ملغي'),
                        default => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'info',
                    }),
                TextColumn::make('enrolled_at')->label(__('تاريخ التسجيل'))->dateTime()->sortable(),
                TextColumn::make('completed_at')->label(__('تاريخ الإكمال'))->dateTime()->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('الحالة'))
                    ->options(['active' => __('نشط'), 'completed' => __('مكتمل'), 'cancelled' => __('ملغي')]),
            ])
            ->recordActions([Action::make('issueCertificate')
    ->label(__('إصدار شهادة'))
    ->icon('heroicon-o-academic-cap')
    ->color('success')
    ->requiresConfirmation()
    ->visible(fn (Enrollment $record) => $record->status === 'completed'
        && ! Certificate::where('student_id', $record->student_id)
            ->where('course_id', $record->course_id)->exists())
    ->action(function (Enrollment $record) {
        try {
            app(IssueCertificate::class)->handle(auth()->user(), $record);
            Notification::make()->title(__('تم إصدار الشهادة'))->success()->send();
        } catch (AuthorizationException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();
        }
    }),
    
                EditAction::make(),
            ])
            ->defaultSort('enrolled_at', 'desc');
    }
}