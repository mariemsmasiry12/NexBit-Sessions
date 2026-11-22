<?php

namespace Database\Seeders;

use App\Models\Track;
use Illuminate\Database\Seeder;

class TrackSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = [
            ['name' => 'Foundations', 'slug' => 'foundations', 'description' => 'الأساس: افهم الأساسيات من أول خطوة.'],
            ['name' => 'Builder', 'slug' => 'builder', 'description' => 'ابنِ مشاريع حقيقية بإيدك.'],
            ['name' => 'Engineer', 'slug' => 'engineer', 'description' => 'اشتغل بأسلوب المهندسين: تصميم واختبار وجودة.'],
            ['name' => 'Professional', 'slug' => 'professional', 'description' => 'جهّز نفسك لسوق الشغل.'],
        ];

        foreach ($tracks as $i => $track) {
            Track::updateOrCreate(['slug' => $track['slug']], $track + ['sort_order' => $i + 1]);
        }
    }
}
