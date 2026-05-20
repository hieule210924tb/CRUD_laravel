<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ClassroomRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateForTeacher(int $teacherId, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function syncTeachers(int $classroomId, array $teacherPivot): void;

    public function listForSelect(): Collection;
}
