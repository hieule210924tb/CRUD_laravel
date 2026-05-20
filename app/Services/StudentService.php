<?php

namespace App\Services;

use App\Constants\FileConstant;
use App\Constants\StudentStatusConstant;
use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentService
{
    public function __construct(protected StudentRepositoryInterface $repository)
    {
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function paginateForTeacher(int $teacherId, array $filters): LengthAwarePaginator
    {
        return $this->repository->paginateForTeacher($teacherId, $filters);
    }

    public function find(int $id): Student
    {
        return $this->repository->findOrFail($id);
    }

    public function create(array $data, int $creatorId): Student
    {
        return DB::transaction(function () use ($data, $creatorId) {
            $payload = collect($data)->only([
                'classroom_id', 'student_code', 'name', 'dob', 'gender',
                'address', 'parent_name', 'parent_phone',
            ])->toArray();

            $payload['created_by'] = $creatorId;
            $payload['status'] = StudentStatusConstant::PENDING;

            if (! empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
                $payload['avatar'] = $this->storeAvatar($data['avatar']);
            }

            return $this->repository->create($payload);
        });
    }

    public function update(int $id, array $data): Student
    {
        return DB::transaction(function () use ($id, $data) {
            $student = $this->repository->findOrFail($id);

            $payload = collect($data)->only([
                'classroom_id', 'student_code', 'name', 'dob', 'gender',
                'address', 'parent_name', 'parent_phone', 'status',
            ])->toArray();

            if (! empty($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
                $this->deleteAvatar($student->avatar);
                $payload['avatar'] = $this->storeAvatar($data['avatar']);
            }

            return $this->repository->update($id, $payload);
        });
    }

    public function approve(int $id, int $approverId): Student
    {
        $student = $this->repository->findOrFail($id);

        return $this->repository->approve($student, $approverId);
    }

    public function delete(int $id): bool
    {
        $student = $this->repository->findOrFail($id);
        $this->deleteAvatar($student->avatar);

        return $this->repository->delete($id);
    }

    protected function storeAvatar(UploadedFile $file): string
    {
        return $file->store(FileConstant::PATH_STUDENT_AVATAR, FileConstant::DISK);
    }

    protected function deleteAvatar(?string $path): void
    {
        if ($path && Storage::disk(FileConstant::DISK)->exists($path)) {
            Storage::disk(FileConstant::DISK)->delete($path);
        }
    }
}
