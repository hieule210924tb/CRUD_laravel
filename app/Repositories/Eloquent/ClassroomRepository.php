<?php

namespace App\Repositories\Eloquent;

use App\Models\Classroom;
use App\Repositories\Contracts\ClassroomRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ClassroomRepository extends BaseRepository implements ClassroomRepositoryInterface
{
    public function __construct(Classroom $model)
    {
        parent::__construct($model);
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)->paginate($perPage)->withQueryString();
    }

    public function paginateForTeacher(int $teacherId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->buildQuery($filters)
            ->whereHas('teachers', fn ($q) => $q->where('users.id', $teacherId));

        return $query->paginate($perPage)->withQueryString();
    }

    public function syncTeachers(int $classroomId, array $teacherPivot): void
    {
        $classroom = $this->findOrFail($classroomId);
        $classroom->teachers()->sync($teacherPivot);
    }

    public function listForSelect(): Collection
    {
        return $this->model->newQuery()->orderBy('school_year', 'desc')->orderBy('name')->get(['id', 'name', 'grade', 'school_year']);
    }

    protected function buildQuery(array $filters)
    {
        $query = $this->model->newQuery()
            ->with(['teachers' => fn ($q) => $q->select('users.id', 'users.name')])
            ->withCount('students')
            ->latest();

        if (! empty($filters['keyword'])) {
            $query->where('name', 'like', '%' . $filters['keyword'] . '%');
        }

        if (! empty($filters['school_year'])) {
            $query->where('school_year', $filters['school_year']);
        }

        if (! empty($filters['grade'])) {
            $query->where('grade', $filters['grade']);
        }

        return $query;
    }
}
