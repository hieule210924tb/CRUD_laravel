<?php

namespace App\Models;

use App\Constants\RoleConstant;
use App\Constants\UserStatusConstant;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class, 'classroom_teacher')
            ->withPivot('is_homeroom')
            ->withTimestamps();
    }

    public function isPrincipal(): bool
    {
        return $this->role?->code === RoleConstant::PRINCIPAL;
    }

    public function isTeacher(): bool
    {
        return $this->role?->code === RoleConstant::TEACHER;
    }

    public function isActive(): bool
    {
        return $this->status === UserStatusConstant::ACTIVE;
    }
}
