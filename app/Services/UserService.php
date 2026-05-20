<?php

namespace App\Services;

use App\Constants\FileConstant;
use App\Constants\RoleConstant;
use App\Constants\UserStatusConstant;
use App\Models\Role;
use App\Models\User;
use App\Notifications\TeacherApprovedNotification;
use App\Notifications\TeacherRegisteredNotification;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserService
{
    public function __construct(protected UserRepositoryInterface $repository)
    {
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function paginateTeachers(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginateTeachers($filters);
    }

    public function pendingTeachers(): LengthAwarePaginator
    {
        return $this->repository->pendingTeachers();
    }

    public function registerTeacher(array $data): User
    {
        $user = DB::transaction(function () use ($data) {
            $teacherRole = Role::where('code', RoleConstant::TEACHER)->firstOrFail();

            return $this->repository->create([
                'role_id' => $teacherRole->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'status' => UserStatusConstant::PENDING,
            ]);
        });

        $user->notify(new TeacherRegisteredNotification());

        return $user;
    }

    public function createTeacher(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $teacherRole = Role::where('code', RoleConstant::TEACHER)->firstOrFail();
            $payload = [
                'role_id' => $teacherRole->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'status' => $data['status'] ?? UserStatusConstant::ACTIVE,
            ];

            if (! empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
                $payload['avatar'] = $this->storeAvatar($data['avatar']);
            }

            return $this->repository->create($payload);
        });
    }

    public function updateTeacher(int $id, array $data): User
    {
        return DB::transaction(function () use ($id, $data) {
            $user = $this->repository->findOrFail($id);

            $payload = collect($data)->only(['name', 'email', 'phone', 'status'])->toArray();

            if (! empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }

            if (! empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
                $this->deleteAvatar($user->avatar);
                $payload['avatar'] = $this->storeAvatar($data['avatar']);
            }

            return $this->repository->update($id, $payload);
        });
    }

    public function approve(int $id): User
    {
        $user = $this->repository->update($id, [
            'status' => UserStatusConstant::ACTIVE,
        ]);

        $user->notify(new TeacherApprovedNotification());

        return $user;
    }

    public function setStatus(int $id, string $status): User
    {
        return $this->repository->update($id, ['status' => $status]);
    }

    public function delete(int $id): bool
    {
        $user = $this->repository->findOrFail($id);
        $this->deleteAvatar($user->avatar);

        return $this->repository->delete($id);
    }

    protected function storeAvatar(UploadedFile $file): string
    {
        return $file->store(FileConstant::PATH_USER_AVATAR, FileConstant::DISK);
    }

    protected function deleteAvatar(?string $path): void
    {
        if ($path && Storage::disk(FileConstant::DISK)->exists($path)) {
            Storage::disk(FileConstant::DISK)->delete($path);
        }
    }
}
