<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateTeachers(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function pendingTeachers(): LengthAwarePaginator;
}
