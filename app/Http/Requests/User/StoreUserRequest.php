<?php

namespace App\Http\Requests\User;

use App\Constants\FileConstant;
use App\Constants\UserStatusConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPrincipal() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'status' => ['required', 'in:' . implode(',', UserStatusConstant::all())],
            'avatar' => FileConstant::imageRule(),
        ];
    }
}
