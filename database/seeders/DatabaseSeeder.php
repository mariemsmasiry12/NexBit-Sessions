<?php

namespace Database\Seeders;

use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        CurrentInstitution::ensure();

        // الـ Seeders بتحدد حقول زي role وstatus مباشرة، فبنفتح الحماية هنا بس
        Model::unguarded(function () {
            // الأساسيات: آمنة في أي بيئة
            $this->call([InstitutionSeeder::class, TrackSeeder::class]);

            // بيانات تجريبية بحسابات وكلمات مرور معروفة: محلي بس
            if (app()->environment('local')) {
                $this->call([DemoDataSeeder::class]);
            }

            $this->call([CourseSeeder::class]);

            if (app()->environment('local')) {
                $this->call([DemoDataSeeder::class]); // تاني عشان الكوهورت يلاقي الكورس
            }
        });
    }
}
