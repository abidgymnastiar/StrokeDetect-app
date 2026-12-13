<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('seeded accounts can log in with their assigned roles after repeated seeding', function (string $email, string $role, string $landingRoute) {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $user = User::where('email', $email)->sole();
    expect($user->role->name)->toBe($role);

    $this->post('/login', [
        'email' => $email,
        'password' => 'password',
    ])->assertRedirect(route($landingRoute));

    $this->assertAuthenticatedAs($user);
})->with([
    'user account' => ['test@example.com', 'user', 'public.home'],
    'admin account' => ['admin@example.com', 'admin', 'admin.dashboard'],
]);

test('seeding preserves an existing account with a matching email', function () {
    $user = User::factory()->create(['email' => 'admin@example.com']);
    $originalPassword = $user->password;

    $this->seed(DatabaseSeeder::class);

    $user->refresh();
    expect($user->role->name)->toBe('user');
    expect($user->password)->toBe($originalPassword);
});
