<?php

namespace App\Http\Requests\Student;

use App\Constants\FileConstant;
use App\Constants\GenderConstant;
use App\Models\Classroom;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        if ($user->isPrincipal()) {
            return true;
        }

        $classroomId = (int) $this->input('classroom_id');
        $classroom = Classroom::find($classroomId);

        return $classroom?->hasTeacher($user->id) ?? false;
    }

    public function rules(): array
    {
        return [
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'student_code' => ['required', 'string', 'max:30', 'unique:students,student_code'],
            'name' => ['required', 'string', 'max:255'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:' . implode(',', GenderConstant::all())],
            'address' => ['nullable', 'string', 'max:500'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'parent_phone' => ['nullable', 'string', 'max:20'],
            'avatar' => FileConstant::imageRule(),
        ];
    }
}
