<?php

use App\Models\User;

test('the login screen is rendered in Indonesian', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('lang="id"', false)
        ->assertSeeText('Tetap masuk');
});

test('users who sign in directly are sent to the public homepage', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('public.home'));
});

test('users continue to the selected menu after signing in', function (string $routeName) {
    $user = User::factory()->create();
    $destination = route($routeName);

    $this->get($destination)->assertRedirect(route('login'));

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect($destination);

    $this->assertAuthenticatedAs($user);
})->with([
    'prediction' => 'user.prediction',
    'history' => 'user.history',
]);

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors(['email' => 'Alamat surel atau kata sandi salah.']);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
