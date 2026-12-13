<?php

use App\Models\Role;
use App\Models\User;

test('visitors can see the public homepage', function () {
    $this->get(route('public.home'))
        ->assertOk()
        ->assertViewIs('public.home')
        ->assertSee(route('user.prediction'))
        ->assertSee(route('user.history'));
});

test('visitors must log in to open a dashboard route', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('signed in users see their account menu on the public homepage', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('public.home'))
        ->assertOk()
        ->assertSeeText($user->name)
        ->assertDontSeeText('Dashboard');
});

test('signed in users can open the protected menus', function (string $routeName, string $heading) {
    $this->actingAs(User::factory()->create());

    $this->get(route($routeName))
        ->assertOk()
        ->assertSeeText($heading);
})->with([
    'prediction' => ['user.prediction', 'Cek Risiko Stroke Anda Sekarang'],
    'history' => ['user.history', 'Belum ada riwayat prediksi'],
]);

test('users are directed to the homepage and are denied access to the admin dashboard', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('dashboard'))->assertRedirect(route('public.home'));
    $this->get(route('admin.dashboard'))->assertForbidden();
});

test('admins are directed to their dashboard', function () {
    $admin = User::factory()->for(Role::where('name', 'admin')->sole())->create();

    $this->actingAs($admin);

    $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    $this->get(route('admin.dashboard'))->assertOk()->assertViewIs('admin.overview.dashboard');
});
