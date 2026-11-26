<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    private static function statuses(): array
{
    return [
        'pending' => __('قيد الانتظار'),
        'paid' => __('مدفوع'),
        'refunded' => __('مسترد'),
    ];
}

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label(__('الطالب'))->searchable()->sortable(),
                TextColumn::make('course.title')->label(__('الكورس'))->searchable()->limit(30),
                TextColumn::make('amount')->label(__('المبلغ'))->money('EGP')->sortable(),
                TextColumn::make('payment_method')->label(__('الطريقة'))->placeholder('-'),
                TextColumn::make('status')
                    ->label(__('الحالة'))
                    ->badge()
                    ->formatStateUsing(fn (string $state) => self::statuses()[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'paid' => 'success',
                        'refunded' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('paid_at')->label(__('تاريخ الدفع'))->dateTime()->placeholder('-')->sortable(),
                TextColumn::make('recordedBy.name')->label(__('سجّله'))->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label(__('تاريخ الإنشاء'))->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('الحالة'))->options(self::statuses()),
            ])
            ->recordActions([
                Action::make('markPaid')
                    ->label(__('تأكيد الدفع'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Payment $record) => $record->status === 'pending')
                    ->action(fn (Payment $record) => $record->markPaid()),
                Action::make('refund')
                    ->label(__('استرداد'))
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Payment $record) => $record->status === 'paid')
                    ->action(fn (Payment $record) => $record->forceFill(['status' => 'refunded'])->save()),
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}