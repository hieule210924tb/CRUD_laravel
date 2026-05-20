<?php

namespace App\Policies;

use App\Models\Classroom;
use App\Models\User;

class ClassroomPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isPrincipal() || $user->isTeacher();
    }

    public function view(User $user, Classroom $classroom): bool
    {
        return $user->isPrincipal() || $classroom->hasTeacher($user->id);
    }

    public function create(User $user): bool
    {
        return $user->isPrincipal() || $user->isTeacher();
    }

    public function update(User $user, Classroom $classroom): bool
    {
        return $user->isPrincipal() || $classroom->hasTeacher($user->id);
    }

    public function delete(User $user, Classroom $classroom): bool
    {
        return $user->isPrincipal() || (int) $classroom->created_by === $user->id;
    }
}
