<?php

namespace Database\Seeders;

use App\Models\Cohort;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * بيانات تجريبية للتطوير المحلي بس (DatabaseSeeder مش بيشغّلها في الإنتاج).
 * كل الحسابات كلمة مرورها: password
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['admin@nexbit.test', 'Admin', 'admin'],
            ['advisor@nexbit.test', 'Advisor', 'advisor'],
            ['teacher@nexbit.test', 'Teacher', 'teacher'],
            ['student@nexbit.test', 'Student', 'student'],
        ];

        foreach ($accounts as [$email, $name, $role]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'role' => $role,
                'password' => 'password',
                'email_verified_at' => now(),
            ]);
        }

        $student = User::where('email', 'student@nexbit.test')->first();
        $course = Course::where('slug', 'foundations')->first();

        $cohort = Cohort::updateOrCreate(['join_code' => 'NEXBIT01'], [
            'name' => 'Foundations - تجريبي',
            'course_id' => $course?->id,
            'teacher_id' => User::where('email', 'teacher@nexbit.test')->value('id'),
            'is_open' => true,
        ]);

        $cohort->members()->syncWithoutDetaching([$student->id]);

        if ($course) {
            $this->seedStudentProgress($student, $course);
        }
    }

    /** تقدّم تجريبي للطالب عشان لوحة الطالب تتعرض بداتا */
    private function seedStudentProgress(User $student, Course $course): void
    {
        Enrollment::updateOrCreate(
            ['student_id' => $student->id, 'course_id' => $course->id],
            ['status' => 'active', 'enrolled_at' => now()->subDays(3)],
        );

        $modules = Module::whereHas('session', fn ($q) => $q->where('course_id', $course->id)->where('number', 1))
            ->orderBy('position')->get();

        if ($modules->count() < 3) {
            return;
        }

        // الأول: خلّصه بس غلط في الاختبار (محتاج مراجعة)
        ModuleProgress::updateOrCreate(['user_id' => $student->id, 'module_id' => $modules[0]->id], [
            'status' => 'completed', 'progress_percentage' => 100, 'needs_review' => true,
            'last_seen_at' => now()->subDay(), 'completed_at' => now()->subDay(),
        ]);

        // التاني: بيتفرج عليه (وقف عند 2:05)
        ModuleProgress::updateOrCreate(['user_id' => $student->id, 'module_id' => $modules[1]->id], [
            'status' => 'in_progress', 'progress_percentage' => 40, 'last_position' => 125,
            'needs_review' => false, 'last_seen_at' => now()->subHour(),
        ]);
    }
}
