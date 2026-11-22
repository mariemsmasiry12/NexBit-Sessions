<?php

namespace Database\Seeders;

use App\Models\Cohort;
use App\Models\Course;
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

        $cohort = Cohort::updateOrCreate(['join_code' => 'NEXBIT01'], [
            'name' => 'Foundations - تجريبي',
            'course_id' => Course::where('slug', 'foundations')->value('id'),
            'teacher_id' => User::where('email', 'teacher@nexbit.test')->value('id'),
            'is_open' => true,
        ]);

        $cohort->members()->syncWithoutDetaching([User::where('email', 'student@nexbit.test')->value('id')]);
    }
}
