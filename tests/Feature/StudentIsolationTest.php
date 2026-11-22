<?php

use App\Models\Cohort;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Support\CurrentInstitution;

beforeEach(function () {
    CurrentInstitution::ensure();

    $this->alice = User::factory()->create(['role' => 'student']);
    $this->bob = User::factory()->create(['role' => 'student']);
    $this->teacher = User::factory()->create(['role' => 'teacher']);
    $this->otherTeacher = User::factory()->create(['role' => 'teacher']);
    $this->advisor = User::factory()->create(['role' => 'advisor']);
    $this->admin = User::factory()->create(['role' => 'admin']);

    // Alice في كوهورت $this->teacher، وBob في كوهورت مدرّس تاني
    $this->cohort = Cohort::factory()->create(['teacher_id' => $this->teacher->id]);
    $this->cohort->members()->attach($this->alice);
    $this->otherCohort = Cohort::factory()->create(['teacher_id' => $this->otherTeacher->id]);
    $this->otherCohort->members()->attach($this->bob);
});

it('lets a student see and update only their own progress', function () {
    $module = Module::factory()->create();
    $aliceProgress = ModuleProgress::factory()->create(['user_id' => $this->alice->id, 'module_id' => $module->id]);

    expect($this->alice->can('view', $aliceProgress))->toBeTrue()
        ->and($this->alice->can('update', $aliceProgress))->toBeTrue()
        ->and($this->bob->can('view', $aliceProgress))->toBeFalse()
        ->and($this->bob->can('update', $aliceProgress))->toBeFalse();
});

it('limits teachers to the progress of their own cohorts', function () {
    $module = Module::factory()->create();
    $aliceProgress = ModuleProgress::factory()->create(['user_id' => $this->alice->id, 'module_id' => $module->id]);
    $bobProgress = ModuleProgress::factory()->create(['user_id' => $this->bob->id, 'module_id' => $module->id]);

    expect($this->teacher->can('view', $aliceProgress))->toBeTrue()
        ->and($this->teacher->can('view', $bobProgress))->toBeFalse()
        ->and($this->teacher->can('update', $aliceProgress))->toBeFalse();
});

it('lets advisors and admins read progress but never edit it', function () {
    $aliceProgress = ModuleProgress::factory()->create(['user_id' => $this->alice->id]);

    expect($this->advisor->can('view', $aliceProgress))->toBeTrue()
        ->and($this->admin->can('view', $aliceProgress))->toBeTrue()
        ->and($this->advisor->can('update', $aliceProgress))->toBeFalse()
        ->and($this->admin->can('update', $aliceProgress))->toBeFalse();
});

it('keeps payments private to the owner and admins', function () {
    $payment = Payment::factory()->create(['student_id' => $this->alice->id]);

    expect($this->alice->can('view', $payment))->toBeTrue()
        ->and($this->admin->can('view', $payment))->toBeTrue()
        ->and($this->bob->can('view', $payment))->toBeFalse()
        ->and($this->teacher->can('view', $payment))->toBeFalse()
        ->and($this->advisor->can('view', $payment))->toBeFalse()
        ->and($this->alice->can('update', $payment))->toBeFalse()
        ->and($this->alice->can('create', Payment::class))->toBeFalse()
        ->and($this->admin->can('update', $payment))->toBeTrue();
});

it('keeps enrollments private to the student, the instructor, advisors and admins', function () {
    $enrollment = Enrollment::factory()->create(['student_id' => $this->alice->id]);
    $enrollment->course->forceFill(['instructor_id' => $this->teacher->id])->save();

    expect($this->alice->can('view', $enrollment))->toBeTrue()
        ->and($this->teacher->can('view', $enrollment->fresh()))->toBeTrue()
        ->and($this->otherTeacher->can('view', $enrollment->fresh()))->toBeFalse()
        ->and($this->bob->can('view', $enrollment))->toBeFalse()
        ->and($this->advisor->can('view', $enrollment))->toBeTrue()
        ->and($this->alice->can('update', $enrollment))->toBeFalse();
});

it('lets a teacher manage only their own cohorts', function () {
    expect($this->teacher->can('update', $this->cohort))->toBeTrue()
        ->and($this->teacher->can('update', $this->otherCohort))->toBeFalse()
        ->and($this->admin->can('update', $this->otherCohort))->toBeTrue()
        ->and($this->alice->can('update', $this->cohort))->toBeFalse()
        ->and($this->alice->can('viewAny', Cohort::class))->toBeFalse();
});

it('lets students see only cohorts they belong to', function () {
    expect($this->alice->can('view', $this->cohort))->toBeTrue()
        ->and($this->alice->can('view', $this->otherCohort))->toBeFalse()
        ->and($this->otherTeacher->can('view', $this->cohort))->toBeFalse();
});

it('lets students change and delete only their own reviews', function () {
    $review = Review::factory()->create(['student_id' => $this->alice->id]);

    expect($this->alice->can('update', $review))->toBeTrue()
        ->and($this->bob->can('update', $review))->toBeFalse()
        ->and($this->bob->can('delete', $review))->toBeFalse()
        ->and($this->admin->can('delete', $review))->toBeTrue()
        ->and($this->admin->can('update', $review))->toBeFalse();
});
