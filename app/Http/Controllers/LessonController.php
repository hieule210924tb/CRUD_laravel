<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Services\LessonService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Http\Requests\Lesson\StoreLessonRequest;

class LessonController extends Controller
{
    public function __construct(
        protected LessonService $lessonService,
    ) {
    }

    public function getAll(Request $request): View
    {
        $user = $request->user();
        $filters = $request->only(['keyword', 'status']);

        $lessons = $this->lessonService->paginateForTeacher($user->id, $filters);

        return view('lesson.getAll', compact('lessons', 'filters'));
    }
    public function create(): View
    {
        return view('lesson.create');
    }
    public function store(StoreLessonRequest $request)
    {
        $data = $request->all();
        $data['teacher_id'] = Auth::id();
        $this->lessonService->create($data);
        return redirect()->route('lesson.getAll')->with('success', 'Thêm bài giảng thành công');
    }
    public function show(Lesson $lesson): View
    {
        return view('lesson.show', compact('lesson'));
    }

    public function edit(Request $request, Lesson $lesson): View
    {
        return view('lesson.edit', compact('lesson'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        
        $this->lessonService->update($lesson->id, $request->all());
        return redirect()->route('lesson.getAll')->with('success', 'Cập nhật bài giảng thành công');
    }
    public function destroy(Lesson $lesson): RedirectResponse
    {
        $this->lessonService->delete($lesson->id);

        return back()->with('success', 'Đã xóa bài học.');
    }
}
