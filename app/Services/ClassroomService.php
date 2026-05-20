<?php

namespace App\Services;

use App\Models\Classroom;
use App\Repositories\Contracts\ClassroomRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ClassroomService
{
    public function __construct(protected ClassroomRepositoryInterface $repository)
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

    public function find(int $id): Classroom
    {
        return $this->repository->findOrFail($id);
    }

    public function create(array $data, ?int $creatorId = null): Classroom
    {
        return DB::transaction(function () use ($data, $creatorId) {
            $classroom = $this->repository->create([
                'created_by' => $creatorId,
                'name' => $data['name'],
                'grade' => $data['grade'],
                'school_year' => $data['school_year'],
                'description' => $data['description'] ?? null,
            ]);

            $teachers = $data['teachers'] ?? [];
            $homeroomId = $data['homeroom_id'] ?? null;

            if ($creatorId && ! in_array($creatorId, array_map('intval', $teachers), true)) {
                $teachers[] = $creatorId;
                $homeroomId = $homeroomId ?: $creatorId;
            }

            $this->syncTeachers($classroom->id, $teachers, $homeroomId);

            return $classroom->refresh()->load('teachers');
        });
    }

    public function update(int $id, array $data): Classroom
    {
        return DB::transaction(function () use ($id, $data) {
            $classroom = $this->repository->update($id, [
                'name' => $data['name'],
                'grade' => $data['grade'],
                'school_year' => $data['school_year'],
                'description' => $data['description'] ?? null,
            ]);

            $this->syncTeachers($classroom->id, $data['teachers'] ?? [], $data['homeroom_id'] ?? null);

            return $classroom->refresh()->load('teachers');
        });
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function listForSelect(): Collection
    {
        return $this->repository->listForSelect();
    }

    protected function syncTeachers(int $classroomId, array $teacherIds, ?int $homeroomId): void
    {
        $pivot = collect($teacherIds)->mapWithKeys(function ($teacherId) use ($homeroomId) {
            return [$teacherId => ['is_homeroom' => (int) $teacherId === (int) $homeroomId]];
        })->toArray();

        $this->repository->syncTeachers($classroomId, $pivot);
    }
}
