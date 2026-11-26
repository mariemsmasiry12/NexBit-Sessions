<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Enums\Role;
use App\Models\Course;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label(__('الطالب'))
                    ->relationship(
                        name: 'student',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->where('role', Role::Student->value),
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabledOn('edit')
                    ->dehydrated(fn (string $operation) => $operation === 'create'),
                Select::make('course_id')
                    ->label(__('الكورس'))
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set, string $operation) {
                        if ($operation === 'create' && $state) {
                            $set('amount', Course::find($state)?->price ?? 0);
                        }
                    })
                    ->disabledOn('edit')
                    ->dehydrated(fn (string $operation) => $operation === 'create'),
                TextInput::make('amount')
                    ->label(__('المبلغ'))
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->prefix('EGP')
                    ->disabledOn('edit')
                    ->dehydrated(fn (string $operation) => $operation === 'create')
                    ->helperText(fn (string $operation) => $operation === 'create' ? __('بيتعبّى تلقائيًا من سعر الكورس، وتقدري تعدّليه.') : __('المبلغ ما يتعدّلش بعد التسجيل.')),
                Select::make('payment_method')
                    ->label(__('طريقة الدفع'))
                    ->options([
                        'cash' => __('كاش'),
                        'bank_transfer' => __('تحويل بنكي'),
                        'instapay' => __('إنستاباي'),
                        'wallet' => __('محفظة إلكترونية'),
                    ])
                    ->required(),
                Select::make('status')
                    ->label(__('الحالة'))
                    ->options(['pending' => __('قيد الانتظار'), 'paid' => __('مدفوع')])
                    ->default('pending')
                    ->required()
                    ->visibleOn('create'),
                TextInput::make('receipt_path')
                    ->label(__('رابط الإيصال'))
                    ->maxLength(255),
                Textarea::make('notes')
                    ->label(__('ملاحظات'))
                    ->columnSpanFull(),
            ]);
    }
}