<?php

namespace App\Http\Requests\Student;

use App\Constants\FileConstant;
use App\Constants\GenderConstant;
use App\Constants\StudentStatusConstant;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $student = $this->route('student');

        return $this->user()->can('update', $student instanceof Student ? $student : Student::class);
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id ?? $this->route('student');

        return [
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'student_code' => ['required', 'string', 'max:30', Rule::unique('students', 'student_code')->ignore($studentId)],
            'name' => ['required', 'string', 'max:255'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:' . implode(',', GenderConstant::all())],
            'address' => ['nullable', 'string', 'max:500'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'parent_phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:' . implode(',', StudentStatusConstant::all())],
            'avatar' => FileConstant::imageRule(),
        ];
    }
}
