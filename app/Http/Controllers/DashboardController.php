<?php

namespace App\Http\Controllers;

use App\Services\ClassroomService;
use App\Services\StudentService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected ClassroomService $classroomService,
        protected StudentService $studentService,
    ) {
    }

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isPrincipal()) {
            $stats = [
                'teachers' => $this->userService->paginateTeachers([])->total(),
                'pending_teachers' => $this->userService->pendingTeachers()->total(),
                'classrooms' => $this->classroomService->paginate([])->total(),
                'students' => $this->studentService->paginate([])->total(),
            ];
        } else {
            $stats = [
                'classrooms' => $this->classroomService->paginateForTeacher($user->id, [])->total(),
                'students' => $this->studentService->paginateForTeacher($user->id, [])->total(),
            ];
        }

        return view('dashboard', compact('stats'));
    }
}
