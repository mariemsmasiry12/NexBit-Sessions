<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => fn () => CurrentInstitution::ensure()->id,
            'student_id' => User::factory(),
            'course_id' => Course::factory(),
            'status' => 'active',
            'enrolled_at' => now(),
        ];
    }
}
