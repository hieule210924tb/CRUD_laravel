<?php

namespace App\Repositories\Contracts;

use App\Models\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StudentRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateForTeacher(int $teacherId, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function approve(Student $student, int $approverId): Student;
}
