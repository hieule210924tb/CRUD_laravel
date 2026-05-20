<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Student;
use App\Services\ClassroomService;
use App\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(
        protected StudentService $studentService,
        protected ClassroomService $classroomService,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->only(['keyword', 'classroom_id', 'status']);

        $students = $user->isPrincipal()
            ? $this->studentService->paginate($filters)
            : $this->studentService->paginateForTeacher($user->id, $filters);

        $classrooms = $this->classroomService->listForSelect();

        return view('students.index', compact('students', 'filters', 'classrooms'));
    }

    public function create(): View
    {
        $this->authorize('create', Student::class);
        $classrooms = $this->classroomService->listForSelect();

        return view('students.create', compact('classrooms'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->studentService->create(
            $request->validated() + ['avatar' => $request->file('avatar')],
            $request->user()->id,
        );

        return redirect()->route('students.index')->with('success', 'Tạo học sinh thành công. Đang chờ duyệt.');
    }

    public function show(Student $student): View
    {
        $this->authorize('view', $student);
        $student->load(['classroom', 'creator', 'approver']);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $this->authorize('update', $student);
        $classrooms = $this->classroomService->listForSelect();

        return view('students.edit', compact('student', 'classrooms'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->studentService->update($student->id, $request->validated() + ['avatar' => $request->file('avatar')]);

        return redirect()->route('students.show', $student)->with('success', 'Cập nhật học sinh thành công.');
    }

    public function approve(Request $request, Student $student): RedirectResponse
    {
        $this->authorize('approve', $student);
        $this->studentService->approve($student->id, $request->user()->id);

        return back()->with('success', 'Đã duyệt học sinh ' . $student->name);
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->authorize('delete', $student);
        $this->studentService->delete($student->id);

        return back()->with('success', 'Đã xóa học sinh.');
    }
}
