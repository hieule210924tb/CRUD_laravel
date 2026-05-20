<?php

namespace App\Http\Controllers;

use App\Constants\RoleConstant;
use App\Http\Requests\Classroom\StoreClassroomRequest;
use App\Http\Requests\Classroom\UpdateClassroomRequest;
use App\Models\Classroom;
use App\Models\User;
use App\Services\ClassroomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function __construct(protected ClassroomService $classroomService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->only(['keyword', 'school_year', 'grade']);

        $classrooms = $user->isPrincipal()
            ? $this->classroomService->paginate($filters)
            : $this->classroomService->paginateForTeacher($user->id, $filters);

        return view('classrooms.index', compact('classrooms', 'filters'));
    }

    public function create(): View
    {
        $this->authorize('create', Classroom::class);
        $teachers = $this->teachersForSelect();

        return view('classrooms.create', compact('teachers'));
    }

    public function store(StoreClassroomRequest $request): RedirectResponse
    {
        $this->classroomService->create($request->validated(), $request->user()->id);

        return redirect()->route('classrooms.index')->with('success', 'Tạo lớp học thành công.');
    }

    public function show(Classroom $classroom): View
    {
        $this->authorize('view', $classroom);
        $classroom->load(['teachers', 'students' => fn ($q) => $q->latest()]);

        return view('classrooms.show', compact('classroom'));
    }

    public function edit(Classroom $classroom): View
    {
        $this->authorize('update', $classroom);
        $teachers = $this->teachersForSelect();
        $classroom->load('teachers');

        return view('classrooms.edit', compact('classroom', 'teachers'));
    }

    public function update(UpdateClassroomRequest $request, Classroom $classroom): RedirectResponse
    {
        $this->classroomService->update($classroom->id, $request->validated());

        return redirect()->route('classrooms.show', $classroom)->with('success', 'Cập nhật lớp học thành công.');
    }

    public function destroy(Classroom $classroom): RedirectResponse
    {
        $this->authorize('delete', $classroom);
        $this->classroomService->delete($classroom->id);

        return redirect()->route('classrooms.index')->with('success', 'Đã xóa lớp học.');
    }

    protected function teachersForSelect()
    {
        return User::whereHas('role', fn ($q) => $q->where('code', RoleConstant::TEACHER))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }
}
