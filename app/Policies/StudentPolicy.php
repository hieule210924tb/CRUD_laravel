<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isPrincipal() || $user->isTeacher();
    }

    public function view(User $user, Student $student): bool
    {
        return $user->isPrincipal() || $student->classroom?->hasTeacher($user->id);
    }

    public function create(User $user): bool
    {
        return $user->isPrincipal() || $user->isTeacher();
    }

    public function update(User $user, Student $student): bool
    {
        return $user->isPrincipal() || $student->classroom?->hasTeacher($user->id);
    }

    public function approve(User $user, Student $student): bool
    {
        return $user->isPrincipal() || $student->classroom?->hasTeacher($user->id);
    }

    public function delete(User $user, Student $student): bool
    {
        return $user->isPrincipal() || $student->classroom?->hasTeacher($user->id);
    }
}
