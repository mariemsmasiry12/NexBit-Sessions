<?php

namespace Database\Factories;

use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

class CohortFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => fn () => CurrentInstitution::ensure()->id,
            'name' => fake()->words(3, true),
            'is_open' => true,
        ];
    }

    public function closed(): static
    {
        return $this->state(['is_open' => false]);
    }
}
