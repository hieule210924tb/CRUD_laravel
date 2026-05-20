<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(protected UserService $userService)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['keyword', 'status']);
        $users = $this->userService->paginateTeachers($filters);

        return view('users.index', compact('users', 'filters'));
    }

    public function pending(): View
    {
        $users = $this->userService->pendingTeachers();

        return view('users.pending', compact('users'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->createTeacher($request->validated() + ['avatar' => $request->file('avatar')]);

        return redirect()->route('users.index')->with('success', 'Tạo giáo viên thành công.');
    }

    public function show(User $user): View
    {
        $user->load('role', 'classrooms');

        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->updateTeacher($user->id, $request->validated() + ['avatar' => $request->file('avatar')]);

        return redirect()->route('users.index')->with('success', 'Cập nhật giáo viên thành công.');
    }

    public function approve(User $user): RedirectResponse
    {
        $this->userService->approve($user->id);

        return back()->with('success', 'Đã duyệt giáo viên ' . $user->name);
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->userService->delete($user->id);

        return back()->with('success', 'Đã xóa giáo viên.');
    }
}
