<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $accounts = [
            'test@example.com' => ['name' => 'Test User', 'role' => 'user'],
            'admin@example.com' => ['name' => 'Test Admin', 'role' => 'admin'],
        ];

        $roleIds = Role::query()->whereIn('name', ['user', 'admin'])->pluck('id', 'name');

        User::unguarded(function () use ($accounts, $roleIds): void {
            foreach ($accounts as $email => $attributes) {
                User::query()->firstOrCreate(
                    ['email' => $email],
                    fn (): array => User::factory()->raw([
                        'email' => $email,
                        'name' => $attributes['name'],
                        'role_id' => $roleIds[$attributes['role']],
                    ]),
                );
            }
        });
    }
}
