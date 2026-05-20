<?php

namespace App\Repositories\Contracts;

use App\Models\Lesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface LessonRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateForTeacher(int $teacherId, array $filters = [], int $perPage = 15): LengthAwarePaginator;

}
