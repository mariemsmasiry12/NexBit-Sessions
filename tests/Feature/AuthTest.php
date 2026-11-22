<?php

use App\Actions\ChangeUserRole;
use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Auth\Access\AuthorizationException;

beforeEach(fn () => CurrentInstitution::ensure());

function userWithRole(string $role): User
{
    return User::factory()->create(['role' => $role]);
}

it('logs who changed a role, with old and new value', function () {
    $admin = userWithRole('admin');
    $student = userWithRole('student');
    $this->actingAs($admin);

    // الأدمن العادي ما يدّيش دور أدمن، لكن يدّي مدرّس
    (new ChangeUserRole)->handle($admin, $student, Role::Teacher);

    $log = AuditLog::where('action', 'user.role_changed')->latest('id')->first();

    expect($student->fresh()->role)->toBe('teacher')
        ->and($log->actor_id)->toBe($admin->id)
        ->and($log->subject_id)->toBe($student->id)
        ->and($log->old_values)->toBe(['role' => 'student'])
        ->and($log->new_values)->toBe(['role' => 'teacher']);
});

it('logs a direct role change too, not only the action', function () {
    $user = userWithRole('student');

    $user->forceFill(['role' => 'teacher'])->save();

    expect(AuditLog::where('action', 'user.role_changed')->where('subject_id', $user->id)->count())->toBe(1);
});

it('logs creating an account with a non-student role', function () {
    $teacher = userWithRole('teacher');

    expect(AuditLog::where('action', 'user.created_with_role')->where('subject_id', $teacher->id)->exists())->toBeTrue();
});

it('does not log unaudited changes or plain students', function () {
    $student = User::factory()->create();
    $student->update(['name' => 'New Name']);

    expect(AuditLog::count())->toBe(0);
});

it('lets only an admin change roles, never their own', function () {
    $student = userWithRole('student');
    $other = userWithRole('student');
    $admin = userWithRole('admin');

    expect(fn () => (new ChangeUserRole)->handle($student, $other, Role::Teacher))
        ->toThrow(AuthorizationException::class);
    expect(fn () => (new ChangeUserRole)->handle($admin, $admin, Role::Student))
        ->toThrow(AuthorizationException::class);
    expect($other->fresh()->role)->toBe('student');
});

it('lets only a super admin grant or remove admin rights', function () {
    $admin = userWithRole('admin');
    $superAdmin = userWithRole('super_admin');
    $student = userWithRole('student');
    $anotherAdmin = userWithRole('admin');

    expect(fn () => (new ChangeUserRole)->handle($admin, $student, Role::Admin))
        ->toThrow(AuthorizationException::class);
    expect(fn () => (new ChangeUserRole)->handle($admin, $anotherAdmin, Role::Student))
        ->toThrow(AuthorizationException::class);

    (new ChangeUserRole)->handle($superAdmin, $student, Role::Admin);
    expect($student->fresh()->role)->toBe('admin');
});

it('logs payment status and amount changes', function () {
    $payment = Payment::factory()->create(['status' => 'pending', 'amount' => 500]);

    $payment->markPaid();
    $payment->forceFill(['amount' => 450])->save();

    expect(AuditLog::where('action', 'payment.status_changed')->first()->new_values)->toBe(['status' => 'paid'])
        ->and(AuditLog::where('action', 'payment.amount_changed')->count())->toBe(1);
});

it('keeps audit logs append-only', function () {
    $log = AuditLog::record('test.event');

    expect(fn () => $log->forceFill(['action' => 'tampered'])->save())->toThrow(LogicException::class);
    expect(fn () => $log->delete())->toThrow(LogicException::class);
    expect(AuditLog::count())->toBe(1);
});
