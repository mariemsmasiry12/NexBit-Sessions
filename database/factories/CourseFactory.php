<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => fn () => CurrentInstitution::ensure()->id,
            'instructor_id' => User::factory()->state(['role' => 'teacher']),
            'category_id' => Category::factory(),
            'title' => fake()->unique()->sentence(3),
            'slug' => fake()->unique()->slug(3),
            'description' => fake()->paragraph(),
            'price' => 0,
            'level' => 'beginner',
            'status' => 'draft',
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published']);
    }
}
