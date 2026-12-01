<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        $roleNames = DB::table('users')->distinct()->pluck('role')->merge(['user', 'admin'])->unique();
        $timestamp = now();

        DB::table('roles')->insert($roleNames->map(fn (string $name): array => [
            'name' => $name,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ])->values()->all());

        $roleIds = DB::table('roles')->pluck('id', 'name');

        Schema::table('users', function (Blueprint $table) use ($roleIds) {
            $table->foreignId('role_id')->default($roleIds['user'])->constrained()->restrictOnDelete();
        });

        foreach ($roleIds->except('user') as $name => $id) {
            DB::table('users')->where('role', $name)->update(['role_id' => $id]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user');
        });

        foreach (DB::table('roles')->pluck('name', 'id') as $id => $name) {
            DB::table('users')->where('role_id', $id)->update(['role' => $name]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });

        Schema::dropIfExists('roles');
    }
};
