<?php

namespace App\Filament\Widgets;

use App\Enums\Role;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $avg = Review::where('is_visible', true)->avg('rating');

        return [
            Stat::make(__('الطلاب'), User::where('role', Role::Student->value)->count())
                ->description(__('المدرّسون: ') . User::where('role', Role::Teacher->value)->count()),
            Stat::make(__('التسجيلات النشطة'), Enrollment::where('status', 'active')->count())
                ->description(__('المكتملة: ') . Enrollment::where('status', 'completed')->count())
                ->color('info'),
            Stat::make(__('الإيرادات المدفوعة'), number_format((float) Payment::where('status', 'paid')->sum('amount'), 2) . ' EGP')
                ->description(__('قيد الانتظار: ') . Payment::where('status', 'pending')->count())
                ->color('success'),
            Stat::make(__('الشهادات الصادرة'), Certificate::count()),
            Stat::make(__('متوسط التقييم'), $avg ? number_format($avg, 1) . ' / 5' : '-')
                ->color('warning'),
        ];
    }
}