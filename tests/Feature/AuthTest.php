<?php

use App\Models\Cohort;
use App\Models\User;
use App\Support\CurrentInstitution;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

beforeEach(fn () => CurrentInstitution::ensure());

function registrationData(Cohort $cohort, array $overrides = []): array
{
    return array_merge([
        'name' => 'Mariam Test',
        'email' => 'student@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'join_code' => $cohort->join_code,
    ], $overrides);
}

it('shows the auth pages to guests', function () {
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
    $this->get('/forgot-password')->assertOk();
});

it('registers a student with a valid join code and joins the cohort', function () {
    $cohort = Cohort::factory()->create();

    $this->post('/register', registrationData($cohort))->assertRedirect('/student');

    $user = User::where('email', 'student@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->refresh()->isStudent())->toBeTrue()
        ->and($user->institution_id)->toBe(CurrentInstitution::id())
        ->and($cohort->members()->whereKey($user->id)->exists())->toBeTrue()
        ->and(Hash::check('password123', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

it('accepts the join code in any case', function () {
    $cohort = Cohort::factory()->create();

    $this->post('/register', registrationData($cohort, ['join_code' => ' '.strtolower($cohort->join_code).' ']))
        ->assertRedirect('/student');
});

it('rejects a wrong join code and creates no user', function () {
    Cohort::factory()->create();

    $this->post('/register', registrationData(Cohort::factory()->make(['join_code' => 'WRONG123'])))
        ->assertSessionHasErrors('join_code');

    expect(User::where('email', 'student@example.com')->exists())->toBeFalse();
});

it('rejects closed and full cohorts', function () {
    $closed = Cohort::factory()->closed()->create();
    $full = Cohort::factory()->create(['max_members' => 1]);
    $full->members()->attach(User::factory()->create());

    $this->post('/register', registrationData($closed))->assertSessionHasErrors('join_code');
    $this->post('/register', registrationData($full))->assertSessionHasErrors('join_code');

    expect(User::where('email', 'student@example.com')->exists())->toBeFalse();
});

it('never lets the form set the role', function () {
    $cohort = Cohort::factory()->create();

    $this->post('/register', registrationData($cohort, ['role' => 'admin', 'institution_id' => 999]));

    $user = User::where('email', 'student@example.com')->first()->refresh();
    expect($user->role)->toBe('student')->and($user->institution_id)->toBe(CurrentInstitution::id());
});

it('rejects a duplicate email and a weak password', function () {
    $cohort = Cohort::factory()->create();
    User::factory()->create(['email' => 'student@example.com']);

    $this->post('/register', registrationData($cohort))->assertSessionHasErrors('email');
    $this->post('/register', registrationData($cohort, ['email' => 'new@example.com', 'password' => '123', 'password_confirmation' => '123']))
        ->assertSessionHasErrors('password');
});

it('sends every role to its own panel after login', function (string $role, string $home) {
    $user = User::factory()->create(['role' => $role, 'password' => 'secret-pass-1']);

    $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass-1'])->assertRedirect($home);
})->with([
    ['student', '/student'],
    ['teacher', '/teacher'],
    ['advisor', '/admin'],
    ['admin', '/admin'],
    ['super_admin', '/admin'],
]);

it('rejects wrong credentials with one generic message', function () {
    $user = User::factory()->create(['password' => 'secret-pass-1']);

    $this->post('/login', ['email' => $user->email, 'password' => 'nope'])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'nope'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('keeps each role out of the other panels', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($student)->get('/student')->assertOk();
    $this->actingAs($student)->get('/teacher')->assertForbidden();
    $this->actingAs($student)->get('/admin')->assertForbidden();

    $this->actingAs($teacher)->get('/teacher')->assertOk();
    $this->actingAs($teacher)->get('/admin')->assertForbidden();
    $this->actingAs($teacher)->get('/student')->assertForbidden();
});

it('redirects guests to login and signed-in users away from it', function () {
    $this->get('/student')->assertRedirect('/login');

    $this->actingAs(User::factory()->create(['role' => 'teacher']))
        ->get('/dashboard')->assertRedirect('/teacher');
});

it('logs out', function () {
    $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

it('sends a reset link without revealing whether the email exists', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
    $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class);
    Notification::assertCount(1);
});

it('resets the password with a valid token', function () {
    $user = User::factory()->create();
    $token = Password::broker()->createToken($user);

    $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'brand-new-pass',
        'password_confirmation' => 'brand-new-pass',
    ])->assertRedirect('/login');

    expect(Hash::check('brand-new-pass', $user->fresh()->password))->toBeTrue();
});

it('rejects an invalid reset token', function () {
    $user = User::factory()->create();

    $this->post('/reset-password', [
        'token' => 'bad-token',
        'email' => $user->email,
        'password' => 'brand-new-pass',
        'password_confirmation' => 'brand-new-pass',
    ])->assertSessionHasErrors('email');
});
