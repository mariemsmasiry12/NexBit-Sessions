<?php

namespace App\Filament\Widgets;

use App\Models\Enrollment;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class EnrollmentsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function getHeading(): string | Htmlable | null
    {
        return __('التسجيلات خلال آخر 6 شهور');
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());

        $counts = Enrollment::where('enrolled_at', '>=', $months->first())
            ->pluck('enrolled_at')
            ->countBy(fn ($date) => $date->format('Y-m'));

        return [
            'datasets' => [[
                'label' => __('تسجيلات جديدة'),
                'data' => $months->map(fn ($m) => $counts[$m->format('Y-m')] ?? 0)->all(),
            ]],
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M Y'))->all(),
        ];
    }
}