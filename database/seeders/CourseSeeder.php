<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Module;
use App\Models\Track;
use App\Models\User;
use App\Models\WorkshopSession;
use Illuminate\Database\Seeder;

/** كورس Foundations وهيكل السيشنات. العناوين مؤقتة وبتتعدّل من المحتوى الحقيقي. */
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::updateOrCreate(
            ['slug' => 'software-engineering'],
            ['name' => 'هندسة البرمجيات', 'description' => 'أساسيات وتطبيقات هندسة البرمجيات.', 'is_active' => true],
        );

        $course = Course::updateOrCreate(['slug' => 'foundations'], [
            'category_id' => $category->id,
            'track_id' => Track::where('slug', 'foundations')->value('id'),
            'instructor_id' => User::where('role', 'teacher')->value('id'),
            'title' => 'Foundations',
            'description' => 'المستوى الأول: ابدأ من أول خطوة.',
            'price' => 0,
            'level' => 'beginner',
            'status' => 'published',
        ]);

        $session = WorkshopSession::updateOrCreate(['course_id' => $course->id, 'number' => 1], [
            'title' => 'إيه اللي بيحصل لما تدوس؟',
            'slug' => 'session-01',
            'summary' => 'رحلة الضغطة من المتصفح لحد ما الصفحة تظهر.',
            'status' => 'published',
            'estimated_minutes' => 60,
            'published_at' => now(),
        ]);

        foreach (['قريباً 02' => 2, 'قريباً 03' => 3] as $title => $number) {
            WorkshopSession::updateOrCreate(['course_id' => $course->id, 'number' => $number], [
                'title' => $title,
                'slug' => 'session-0'.$number,
                'status' => 'coming_soon',
            ]);
        }

        $modules = [
            ['مقدمة', 'core', 5],
            ['الشرح الأساسي', 'core', 20],
            ['تطبيق عملي', 'core', 20],
            ['اختبار قصير', 'core', 10],
            ['تعمّق إضافي', 'extended', 15],
        ];

        foreach ($modules as $i => [$title, $kind, $minutes]) {
            Module::updateOrCreate(
                ['workshop_session_id' => $session->id, 'position' => $i + 1],
                ['title' => $title, 'kind' => $kind, 'minutes' => $minutes],
            );
        }
    }
}
