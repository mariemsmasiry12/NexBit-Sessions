<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => fn () => CurrentInstitution::ensure()->id,
            'student_id' => User::factory(),
            'course_id' => Course::factory(),
            'certificate_number' => 'NB-'.Str::upper(Str::random(10)),
            'issued_at' => now()->toDateString(),
        ];
    }
}
