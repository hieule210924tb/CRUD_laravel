<?php

namespace App\Repositories\Eloquent;

use App\Models\Lesson;
use App\Repositories\Contracts\LessonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LessonRepository extends BaseRepository implements LessonRepositoryInterface
{
    public function __construct(Lesson $model)
    {
        parent::__construct($model);
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)->paginate($perPage)->withQueryString();
    }

    public function paginateForTeacher(int $teacherId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)
            ->where('teacher_id', $teacherId)
            ->paginate($perPage)
            ->withQueryString();
    }

    protected function buildQuery(array $filters)
    {
        $query = $this->model->newQuery()->latest();

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['keyword'])) {
            $keyword = '%' . $filters['keyword'] . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword);
            });
        }

        return $query;
    }
}
