<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q', strict: true)->trim()->limit(255, '')->toString();
        $users = Role::where('name', 'user')->sole()->users()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('email', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->appends(['q' => $search]);

        return view('admin.app.user-management.index', compact('users', 'search'));
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(AdminUserRequest $request): RedirectResponse
    {
        Role::where('name', 'user')->sole()->users()->create($request->validated());

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        abort_unless($user->role?->name === 'user', 404);

        return view('admin.app.user-management.form', ['user' => $user, 'readOnly' => true]);
    }

    public function edit(User $user): View
    {
        abort_unless($user->role?->name === 'user', 404);

        return view('admin.app.user-management.form', ['user' => $user]);
    }

    public function update(AdminUserRequest $request, User $user): RedirectResponse
    {
        $user->fill($request->safe()->only(['name', 'email']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->filled('password')) {
            $user->password = $request->validated('password');
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->role?->name === 'user', 404);

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil dihapus.');
    }
}
