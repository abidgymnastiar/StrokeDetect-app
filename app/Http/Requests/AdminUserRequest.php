<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->route('user');

        abort_if($user !== null && $user->role?->name !== 'user', 404);

        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('admin.users.store')) {
            $this->errorBag = 'createUser';
        }
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        $user = $this->route('user');
        $uniqueEmail = Rule::unique(User::class);

        if ($user !== null) {
            $uniqueEmail->ignore($user);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', $uniqueEmail],
            'password' => $user === null
                ? ['required', Password::min(6)]
                : ['nullable', 'confirmed', Password::defaults()],
        ];
    }
}
