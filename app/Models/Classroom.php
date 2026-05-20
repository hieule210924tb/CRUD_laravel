<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classroom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'name',
        'grade',
        'school_year',
        'description',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'classroom_teacher')
            ->withPivot('is_homeroom')
            ->withTimestamps();
    }

    public function homeroomTeacher(): BelongsToMany
    {
        return $this->teachers()->wherePivot('is_homeroom', true);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function hasTeacher(int $userId): bool
    {
        return $this->teachers()->where('users.id', $userId)->exists();
    }
}
