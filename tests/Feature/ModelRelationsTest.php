<?php

use App\Models\AuditLog;
use App\Models\Cohort;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Institution;
use App\Models\LearningEvent;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Models\WorkshopSession;
use App\Support\CurrentInstitution;

beforeEach(fn () => CurrentInstitution::ensure());

it('links course -> sessions -> modules in order', function () {
    $course = Course::factory()->create();
    $second = WorkshopSession::factory()->for($course)->create(['number' => 2]);
    $first = WorkshopSession::factory()->for($course)->create(['number' => 1]);
    Module::factory()->for($first, 'session')->create(['position' => 2, 'title' => 'B']);
    Module::factory()->for($first, 'session')->create(['position' => 1, 'title' => 'A']);

    expect($course->sessions->pluck('id')->all())->toBe([$first->id, $second->id])
        ->and($first->modules->pluck('title')->all())->toBe(['A', 'B']);
});

it('keeps instructor, status and institution out of mass assignment', function () {
    $course = new Course;
    $course->fill(['title' => 'x', 'instructor_id' => 99, 'status' => 'published', 'institution_id' => 99]);

    expect($course->title)->toBe('x')
        ->and($course->instructor_id)->toBeNull()
        ->and($course->status)->toBeNull()
        ->and($course->institution_id)->toBeNull();
});

it('keeps amount and status out of payment mass assignment', function () {
    $payment = new Payment;
    $payment->fill(['amount' => 1, 'status' => 'paid', 'notes' => 'cash']);

    expect($payment->notes)->toBe('cash')
        ->and($payment->amount)->toBeNull()
        ->and($payment->status)->toBeNull();
});

it('connects enrollment, payment and review to student and course', function () {
    $enrollment = Enrollment::factory()->create();
    $payment = Payment::factory()->create([
        'student_id' => $enrollment->student_id,
        'course_id' => $enrollment->course_id,
        'enrollment_id' => $enrollment->id,
    ]);
    $review = Review::factory()->create(['student_id' => $enrollment->student_id, 'course_id' => $enrollment->course_id]);

    expect($enrollment->payments->first()->is($payment))->toBeTrue()
        ->and($payment->enrollment->is($enrollment))->toBeTrue()
        ->and($enrollment->student->enrollments->count())->toBe(1)
        ->and($review->course->reviews->count())->toBe(1);

    $payment->markPaid();
    expect($payment->fresh()->status)->toBe('paid')->and($payment->fresh()->paid_at)->not->toBeNull();
});

it('generates a unique join code and limits cohort size', function () {
    $a = Cohort::factory()->create(['max_members' => 1]);
    $b = Cohort::factory()->create();

    expect($a->join_code)->toHaveLength(8)->and($a->join_code)->not->toBe($b->join_code)
        ->and($a->canJoin())->toBeTrue();

    $a->members()->attach(User::factory()->create());

    expect($a->isFull())->toBeTrue()
        ->and($a->fresh()->canJoin())->toBeFalse()
        ->and(Cohort::factory()->closed()->create()->canJoin())->toBeFalse();
});

it('tracks module progress with percentage and last position', function () {
    $progress = ModuleProgress::factory()->create();
    $progress->recordPosition(120, 40);

    expect($progress->fresh()->status)->toBe('in_progress')
        ->and($progress->fresh()->progress_percentage)->toBe(40)
        ->and($progress->fresh()->last_position)->toBe(120);

    $progress->markCompleted();
    expect($progress->fresh()->status)->toBe('completed')->and($progress->fresh()->progress_percentage)->toBe(100);
});

it('writes audit logs and learning events', function () {
    $user = User::factory()->create();
    AuditLog::record('role.changed', $user, ['role' => 'student'], ['role' => 'teacher']);
    LearningEvent::record('module.opened', ['from' => 'dashboard'], $user->id);

    expect(AuditLog::count())->toBe(1)
        ->and(AuditLog::first()->new_values)->toBe(['role' => 'teacher'])
        ->and(LearningEvent::first()->user_id)->toBe($user->id);
});

it('uses the standard notifications table for users', function () {
    expect(User::factory()->create()->notifications()->count())->toBe(0);
});

it('scopes courses to the current institution', function () {
    $mine = Course::factory()->create();
    $other = Institution::create(['name' => 'Other', 'slug' => 'other']);
    $theirs = Course::factory()->create(['institution_id' => $other->id]);

    expect(Course::pluck('id')->all())->toContain($mine->id)->not->toContain($theirs->id);
});
