<?php

use App\Models\Certificate;
use App\Models\Cohort;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\User;
use App\Models\WorkshopSession;
use App\Services\StudentProgress;
use App\Support\CurrentInstitution;

beforeEach(function () {
    CurrentInstitution::ensure();

    $this->student = User::factory()->create(['role' => 'student', 'name' => 'Alice Student']);
    $this->course = Course::factory()->published()->create(['title' => 'Foundations Course']);
    $this->session = WorkshopSession::factory()->published()->for($this->course)->create(['number' => 1]);

    // 4 أساسي + 1 إضافي
    $this->modules = collect(range(1, 4))->map(fn ($i) => Module::factory()->for($this->session, 'session')
        ->create(['position' => $i, 'title' => "Core $i", 'kind' => 'core']));
    $this->extra = Module::factory()->extended()->for($this->session, 'session')->create(['position' => 5, 'title' => 'Extra']);

    Enrollment::factory()->create(['student_id' => $this->student->id, 'course_id' => $this->course->id]);
});

function completeModule(User $user, Module $module, array $extra = []): ModuleProgress
{
    return ModuleProgress::factory()->create(array_merge([
        'user_id' => $user->id,
        'module_id' => $module->id,
        'status' => 'completed',
        'progress_percentage' => 100,
    ], $extra));
}

it('computes course progress from core modules only', function () {
    completeModule($this->student, $this->modules[0]);
    completeModule($this->student, $this->extra);

    $progress = app(StudentProgress::class)->forCourse($this->student, $this->course);

    expect($progress)->toBe(['total' => 4, 'done' => 1, 'percentage' => 25]);
});

it('ignores modules of unpublished sessions', function () {
    $draft = WorkshopSession::factory()->for($this->course)->create(['number' => 2, 'status' => 'coming_soon']);
    Module::factory()->for($draft, 'session')->create(['kind' => 'core']);

    expect(app(StudentProgress::class)->forCourse($this->student, $this->course)['total'])->toBe(4);
});

it('shows the dashboard with courses, percentage and stats', function () {
    completeModule($this->student, $this->modules[0]);
    completeModule($this->student, $this->modules[1]);

    $this->actingAs($this->student)->get('/student')
        ->assertOk()
        ->assertSee('Foundations Course')
        ->assertSee('50% مكتمل')
        ->assertSee('2 / 4');
});

it('resumes from the last in-progress module with its position', function () {
    ModuleProgress::factory()->create([
        'user_id' => $this->student->id, 'module_id' => $this->modules[1]->id,
        'status' => 'in_progress', 'progress_percentage' => 40, 'last_position' => 125, 'last_seen_at' => now(),
    ]);

    $this->actingAs($this->student)->get('/student')
        ->assertSee('Core 2')
        ->assertSee('02:05');
});

it('suggests the first unfinished core module when nothing is in progress', function () {
    completeModule($this->student, $this->modules[0]);

    $continue = app(StudentProgress::class)->continueLearning($this->student);

    expect($continue['state'])->toBe('start')->and($continue['module']->title)->toBe('Core 2');
});

it('lists modules that need review', function () {
    completeModule($this->student, $this->modules[2], ['needs_review' => true, 'last_seen_at' => now()]);

    $this->actingAs($this->student)->get('/student')
        ->assertSee('مفاهيم محتاجة مراجعة')
        ->assertSee('Core 3');
});

it('shows cohorts and certificates of the student', function () {
    $cohort = Cohort::factory()->create(['name' => 'My Cohort', 'course_id' => $this->course->id]);
    $cohort->members()->attach($this->student);
    Certificate::factory()->create(['student_id' => $this->student->id, 'course_id' => $this->course->id, 'certificate_number' => 'NB-ALICE1']);

    $this->actingAs($this->student)->get('/student')
        ->assertSee('My Cohort')
        ->assertSee('NB-ALICE1');
});

it('never shows another student\'s data', function () {
    $bob = User::factory()->create(['role' => 'student', 'name' => 'Bob Other']);
    $bobCourse = Course::factory()->published()->create(['title' => 'Bobs Secret Course']);
    Enrollment::factory()->create(['student_id' => $bob->id, 'course_id' => $bobCourse->id]);
    Certificate::factory()->create(['student_id' => $bob->id, 'course_id' => $bobCourse->id, 'certificate_number' => 'NB-BOB999']);
    Cohort::factory()->create(['name' => 'Bobs Cohort'])->members()->attach($bob);
    completeModule($bob, $this->modules[0], ['needs_review' => true, 'last_seen_at' => now()]);

    $this->actingAs($this->student)->get('/student')
        ->assertOk()
        ->assertDontSee('Bobs Secret Course')
        ->assertDontSee('NB-BOB999')
        ->assertDontSee('Bobs Cohort')
        ->assertDontSee('Bob Other')
        ->assertSee('مفيش حاجة محتاجة مراجعة');

    expect(app(StudentProgress::class)->forCourse($this->student, $this->course)['done'])->toBe(0);
});

it('shows friendly empty states to a brand new student', function () {
    $new = User::factory()->create(['role' => 'student']);

    $this->actingAs($new)->get('/student')
        ->assertOk()
        ->assertSee('لسه مش مسجّلة في كورس')
        ->assertSee('مفيش حاجة محتاجة مراجعة');
});

it('enrolls a new student in the course of the cohort they join', function () {
    $cohort = Cohort::factory()->create(['course_id' => $this->course->id]);

    $this->post('/register', [
        'name' => 'Newbie', 'email' => 'newbie@example.com',
        'password' => 'password123', 'password_confirmation' => 'password123',
        'join_code' => $cohort->join_code,
    ])->assertRedirect('/student');

    $newbie = User::where('email', 'newbie@example.com')->first();

    expect(Enrollment::where('student_id', $newbie->id)->where('course_id', $this->course->id)->exists())->toBeTrue();

    $this->get('/student')->assertSee('Foundations Course');
});

it('keeps the dashboard for students only', function () {
    $this->actingAs(User::factory()->create(['role' => 'teacher']))->get('/student')->assertForbidden();
});
