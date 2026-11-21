
<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

test('user can be created with default student role and hashed password', function () {

    // Ensure tests are using isolated SQLite database
    expect(DB::connection()->getDriverName())->toBe('sqlite');

    // Create user using factory
    $user = User::factory()->create();
    
    // Reload user from database
    $user->refresh();


    // Check default role
    expect($user->role)->toBe('student');

    // Check password is hashed
    expect($user->password)->not->toBe('password');
    expect(Hash::check('password', $user->password))->toBeTrue();

    // Check user exists in test database
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'role' => 'student',
    ]);
});
