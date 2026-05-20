<?php

namespace App\Repositories\Eloquent;

use App\Constants\StudentStatusConstant;
use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudentRepository extends BaseRepository implements StudentRepositoryInterface
{
    public function __construct(Student $model)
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
            ->whereHas('classroom.teachers', fn ($q) => $q->where('users.id', $teacherId));

        return $query->paginate($perPage)->withQueryString();
    }

    public function approve(Student $student, int $approverId): Student
    {
        $student->update([
            'status' => StudentStatusConstant::ACTIVE,
            'approved_by' => $approverId,
            'approved_at' => now(),
        ]);

        return $student->refresh();
    }

    protected function buildQuery(array $filters)
    {
        $query = $this->model->newQuery()->with('classroom')->latest();

        if (! empty($filters['classroom_id'])) {
            $query->where('classroom_id', $filters['classroom_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['keyword'])) {
            $keyword = '%' . $filters['keyword'] . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', $keyword)
                    ->orWhere('student_code', 'like', $keyword);
            });
        }

        return $query;
    }
}
