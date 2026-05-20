<?php

namespace App\Http\Requests\Lesson;

use App\Constants\LessonConstant;
use Illuminate\Foundation\Http\FormRequest;
use App\Constants\FileConstant;

class StoreLessonRequest extends FormRequest
{


    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'file_path' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,mp4', 'max:20480'],
            'status' => ['required', 'in:' . implode(',', LessonConstant::all())],
        ];
    }
}
