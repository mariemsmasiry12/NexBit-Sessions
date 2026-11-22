<?php

namespace Database\Factories;

use App\Models\Course;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkshopSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => fn () => CurrentInstitution::ensure()->id,
            'course_id' => Course::factory(),
            'number' => fake()->unique()->numberBetween(1, 100000),
            'title' => fake()->sentence(4),
            'slug' => fake()->unique()->slug(4),
            'summary' => fake()->sentence(),
            'status' => 'draft',
            'estimated_minutes' => 45,
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published', 'published_at' => now()]);
    }
}
