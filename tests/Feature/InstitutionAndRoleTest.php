<?php

use App\Enums\Role;
use App\Models\Institution;
use App\Models\User;
use App\Support\CurrentInstitution;
use Database\Seeders\InstitutionSeeder;

beforeEach(fn () => CurrentInstitution::forget());

it('seeds a single NexBit institution', function () {
    $this->seed(InstitutionSeeder::class);
    $this->seed(InstitutionSeeder::class);

    expect(Institution::count())->toBe(1)
        ->and(CurrentInstitution::get()->slug)->toBe('nexbit');
});

it('isolates users by institution', function () {
    $this->seed(InstitutionSeeder::class);
    $other = Institution::create(['name' => 'Other', 'slug' => 'other']);

    $mine = User::factory()->create();
    $theirs = User::factory()->create(['institution_id' => $other->id]);

    expect($mine->institution_id)->toBe(CurrentInstitution::id())
        ->and(User::pluck('id')->all())->toContain($mine->id)->not->toContain($theirs->id);
});

it('defaults to student and maps roles to dashboards', function () {
    $user = User::factory()->create();

    expect($user->refresh()->isStudent())->toBeTrue()
        ->and(Role::Teacher->home())->toBe('/teacher')
        ->and(Role::Admin->home())->toBe('/admin');
});

it('does not let anyone change their own role', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    expect($admin->can('changeRole', $admin))->toBeFalse();
});
