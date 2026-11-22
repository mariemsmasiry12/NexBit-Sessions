<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => fn () => CurrentInstitution::ensure()->id,
            'student_id' => User::factory(),
            'course_id' => Course::factory(),
            'amount' => 500,
            'currency' => 'EGP',
            'payment_method' => 'cash',
            'provider' => 'manual',
            'status' => 'pending',
        ];
    }
}
