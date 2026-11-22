<?php

use App\Models\Cohort;
use App\Models\Course;
use App\Models\Institution;
use App\Models\Module;
use App\Models\Track;
use App\Models\User;
use App\Models\WorkshopSession;
use App\Support\CurrentInstitution;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Database\Eloquent\Model;

it('seeds institution, tracks, course and session 01 idempotently', function () {
    CurrentInstitution::ensure();
    User::factory()->create(['role' => 'teacher']);

    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Institution::count())->toBe(1)
        ->and(Track::orderBy('sort_order')->pluck('slug')->all())->toBe(['foundations', 'builder', 'engineer', 'professional'])
        ->and(Course::count())->toBe(1)
        ->and(WorkshopSession::where('status', 'published')->count())->toBe(1)
        ->and(WorkshopSession::where('status', 'coming_soon')->count())->toBe(2)
        ->and(Module::where('kind', 'core')->count())->toBe(4)
        ->and(Module::where('kind', 'extended')->count())->toBe(1);
});

it('does not create demo accounts outside the local environment', function () {
    CurrentInstitution::ensure();
    User::factory()->create(['role' => 'admin']);

    $this->seed(DatabaseSeeder::class);

    expect(User::where('email', 'like', '%@nexbit.test')->exists())->toBeFalse();
});

it('skips the course (without failing) when there is no instructor yet', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Course::count())->toBe(0)->and(Track::count())->toBe(4);
});

it('creates demo accounts for every role and a working join code', function () {
    CurrentInstitution::ensure();
    Model::unguarded(function () {
        $this->seed(DemoDataSeeder::class);   // يعمل المدرّس الأول
        $this->seed(DatabaseSeeder::class);   // يعمل الكورس
        $this->seed(DemoDataSeeder::class);   // يربط الكوهورت بالكورس
    });

    expect(User::where('email', 'admin@nexbit.test')->first()->isAdmin())->toBeTrue()
        ->and(User::where('email', 'teacher@nexbit.test')->first()->isTeacher())->toBeTrue()
        ->and(User::where('email', 'student@nexbit.test')->first()->isStudent())->toBeTrue()
        ->and(Cohort::where('join_code', 'NEXBIT01')->first()->members()->count())->toBe(1);

    $this->post('/register', [
        'name' => 'New Student',
        'email' => 'new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'join_code' => 'nexbit01',
    ])->assertRedirect('/student');
});

it('shows branded error pages', function () {
    $this->get('/no-such-page')->assertNotFound()->assertSee('الصفحة مش موجودة');

    $this->actingAs(User::factory()->create(['role' => 'student']))
        ->get('/teacher')->assertForbidden()->assertSee('رجوع للوحتك');
});
