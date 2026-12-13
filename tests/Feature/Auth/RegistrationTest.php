<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register and continue to their destination', function (string $landingRoute, bool $hasIntendedDestination) {
    if ($hasIntendedDestination) {
        $this->get(route($landingRoute))->assertRedirect(route('login'));
    }

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    expect(User::where('email', 'test@example.com')->sole()->role->name)->toBe('user');
    $response->assertRedirect(route($landingRoute));
})->with([
    'direct registration' => ['public.home', false],
    'registration from history' => ['user.history', true],
]);
