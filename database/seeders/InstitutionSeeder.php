<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    public function run(): void
    {
        Institution::firstOrCreate(
            ['slug' => config('nexbit.institution_slug')],
            ['name' => 'NexBit', 'is_active' => true],
        );
    }
}
