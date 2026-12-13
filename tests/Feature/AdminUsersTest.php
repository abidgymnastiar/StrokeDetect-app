<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->admin = User::factory()->for(Role::where('name', 'admin')->sole())->create();
});

test('only admins can access user management', function () {
    $this->get(route('admin.users.index'))->assertRedirect(route('login'));

    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('admin.users.index'))->assertForbidden();
    $this->post(route('admin.users.store'))->assertForbidden();
    $this->patch(route('admin.users.update', $user))->assertForbidden();
    $this->delete(route('admin.users.destroy', $user))->assertForbidden();
});

test('admins can search regular accounts by name or email', function () {
    $byName = User::factory()->create(['name' => 'Melati', 'email' => 'one@example.com']);
    $byEmail = User::factory()->create(['name' => 'Mawar', 'email' => 'melati@example.com']);
    $other = User::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('admin.users.index', ['q' => '  melati  ']))
        ->assertOk()
        ->assertSee($byName->email)
        ->assertSee($byEmail->email)
        ->assertDontSee($other->email)
        ->assertSee($this->admin->email)
        ->assertViewHas('users', fn ($users): bool => $users->getCollection()->modelKeys() === [$byEmail->id, $byName->id]);
});

test('admins can add view edit and remove regular accounts', function () {
    $this->actingAs($this->admin);
    $this->get(route('admin.users.create'))
        ->assertOk()
        ->assertViewIs('admin.app.user-management.index')
        ->assertSeeText('Tambah pengguna')
        ->assertSee('x-init="$el.showModal()"', false);

    $this->post(route('admin.users.store'), [
        'name' => 'Melati',
        'email' => 'melati@example.com',
        'password' => 'sandi6',
        'role_id' => $this->admin->role_id,
    ])->assertRedirect(route('admin.users.index'));

    $user = User::where('email', 'melati@example.com')->sole();
    expect($user->role->name)->toBe('user');
    expect(Hash::check('sandi6', $user->password))->toBeTrue();

    $this->get(route('admin.users.show', $user))->assertOk()->assertSee('melati@example.com');
    $this->get(route('admin.users.edit', $user))->assertOk()->assertSee('melati@example.com');

    $this->patch(route('admin.users.update', $user), [
        'name' => 'Melati Baru',
        'email' => 'melati@example.com',
        'password' => null,
    ])->assertRedirect(route('admin.users.index'));

    expect($user->fresh()->name)->toBe('Melati Baru');
    expect($user->fresh()->password)->toBe($user->password);

    $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.users.index'));
    $this->assertModelMissing($user);
});

test('user management rejects duplicate emails and administrator accounts', function () {
    $user = User::factory()->create();
    $this->actingAs($this->admin);

    $this->patch(route('admin.users.update', $user), [
        'name' => $user->name,
        'email' => $this->admin->email,
    ])->assertSessionHasErrors('email');

    $this->get(route('admin.users.show', $this->admin))->assertNotFound();
    $this->get(route('admin.users.edit', $this->admin))->assertNotFound();
    $this->patch(route('admin.users.update', $this->admin))->assertNotFound();
    $this->delete(route('admin.users.destroy', $this->admin))->assertNotFound();
    $this->assertModelExists($this->admin);
});

test('failed user creation returns to the filtered list with modal validation errors', function () {
    $list = route('admin.users.index', ['q' => 'Melati']);

    $this->actingAs($this->admin)
        ->from($list)
        ->post(route('admin.users.store'), [
            'name' => 'Melati',
            'email' => 'melati@example.com',
            'password' => 'short',
        ])
        ->assertRedirect($list)
        ->assertSessionHasErrorsIn('createUser', ['password' => 'Kata sandi minimal 6 karakter.'])
        ->assertSessionHasInput('name', 'Melati')
        ->assertSessionMissing('_old_input.password');
});
