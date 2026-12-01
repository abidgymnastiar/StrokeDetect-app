<?php

use App\Models\Role;
use App\Models\User;

test('visitors can see the public homepage', function () {
    $this->get(route('public.home'))
        ->assertOk()
        ->assertViewIs('public.home');
});

test('visitors must log in to open either dashboard', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('users can open their dashboard and are denied access to the admin dashboard', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('dashboard'))->assertOk()->assertViewIs('user.dashboard');
    $this->get(route('admin.dashboard'))->assertForbidden();
});

test('admins are directed to their dashboard', function () {
    $admin = User::factory()->for(Role::where('name', 'admin')->sole())->create();

    $this->actingAs($admin);

    $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    $this->get(route('admin.dashboard'))->assertOk()->assertViewIs('admin.dashboard');
});
