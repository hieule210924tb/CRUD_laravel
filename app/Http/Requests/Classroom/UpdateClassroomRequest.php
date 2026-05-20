<?php

namespace App\Http\Requests\Classroom;

use App\Models\Classroom;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        $classroom = $this->route('classroom');

        return $this->user()->can('update', $classroom instanceof Classroom ? $classroom : Classroom::class);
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
