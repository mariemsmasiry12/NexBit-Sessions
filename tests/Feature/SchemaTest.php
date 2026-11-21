<?php

use Illuminate\Support\Facades\Schema;

it('has the session-app and commerce tables', function () {
    foreach ([
        'institutions', 'tracks', 'categories', 'courses', 'workshop_sessions', 'modules',
        'cohorts', 'cohort_members', 'enrollments', 'module_progress', 'payments', 'reviews',
        'certificates', 'audit_logs', 'learning_events', 'notifications',
    ] as $table) {
        expect(Schema::hasTable($table))->toBeTrue("missing table: $table");
    }
});

it('replaced lessons with modules', function () {
    expect(Schema::hasTable('lessons'))->toBeFalse()
        ->and(Schema::hasTable('lesson_progress'))->toBeFalse();
});

it('scopes the commerce tables to an institution', function () {
    foreach (['categories', 'courses', 'enrollments', 'reviews', 'payments', 'certificates'] as $table) {
        expect(Schema::hasColumn($table, 'institution_id'))->toBeTrue("no institution_id on $table");
    }
});

it('supports manual and gateway payments', function () {
    expect(Schema::hasColumns('payments', ['provider', 'recorded_by', 'enrollment_id', 'transaction_id', 'meta']))->toBeTrue();
});

it('tracks percentage, last position and status per module', function () {
    expect(Schema::hasColumns('module_progress', ['status', 'progress_percentage', 'last_position', 'needs_review']))->toBeTrue();
});

it('has the columns the join flow needs', function () {
    expect(Schema::hasColumns('cohorts', ['institution_id', 'course_id', 'join_code', 'is_open']))->toBeTrue()
        ->and(Schema::hasColumn('users', 'institution_id'))->toBeTrue();
});
