<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => fn () => CurrentInstitution::ensure()->id,
            'student_id' => User::factory(),
            'course_id' => Course::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(),
            'is_visible' => true,
        ];
    }
}
