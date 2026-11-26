<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CourseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')->label(__('العنوان')),
                TextEntry::make('slug')->label(__('الرابط')),
                TextEntry::make('instructor.name')->label(__('المدرّس')),
                TextEntry::make('category.name')->label(__('التصنيف')),
                TextEntry::make('track.name')->label(__('المسار'))->placeholder('-'),
                TextEntry::make('description')->label(__('الوصف'))->placeholder('-')->columnSpanFull(),
                TextEntry::make('price')->label(__('السعر'))->money('EGP'),
                TextEntry::make('level')->label(__('المستوى')),
                TextEntry::make('status')->label(__('الحالة'))->badge(),
                TextEntry::make('created_at')->label(__('تاريخ الإنشاء'))->dateTime()->placeholder('-'),
            ]);
    }
}