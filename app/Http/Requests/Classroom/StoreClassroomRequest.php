<?php

namespace App\Http\Requests\Classroom;

use Illuminate\Foundation\Http\FormRequest;

class StoreClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && ($user->isPrincipal() || $user->isTeacher());
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'grade' => ['required', 'integer', 'between:1,12'],
            'school_year' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'teachers' => ['nullable', 'array'],
            'teachers.*' => ['integer', 'exists:users,id'],
            'homeroom_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
