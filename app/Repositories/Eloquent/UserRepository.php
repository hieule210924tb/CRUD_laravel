<?php

namespace App\Repositories\Eloquent;

use App\Constants\RoleConstant;
use App\Constants\UserStatusConstant;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)->paginate($perPage)->withQueryString();
    }

    public function paginateTeachers(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['role'] = RoleConstant::TEACHER;

        return $this->buildQuery($filters)->paginate($perPage)->withQueryString();
    }

    public function pendingTeachers(): LengthAwarePaginator
    {
        return $this->paginateTeachers(['status' => UserStatusConstant::PENDING]);
    }

    protected function buildQuery(array $filters)
    {
        $query = $this->model->newQuery()->with('role')->latest();

        if (! empty($filters['role'])) {
            $query->whereHas('role', fn ($q) => $q->where('code', $filters['role']));
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['keyword'])) {
            $keyword = '%' . $filters['keyword'] . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', $keyword)
                    ->orWhere('email', 'like', $keyword)
                    ->orWhere('phone', 'like', $keyword);
            });
        }

        return $query;
    }
}
