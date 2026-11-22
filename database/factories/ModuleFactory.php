<?php

namespace Database\Factories;

use App\Models\WorkshopSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'workshop_session_id' => WorkshopSession::factory(),
            'title' => fake()->sentence(3),
            'kind' => 'core',
            'position' => 0,
            'minutes' => 10,
            'content' => ['blocks' => []],
        ];
    }

    public function extended(): static
    {
        return $this->state(['kind' => 'extended']);
    }
}
