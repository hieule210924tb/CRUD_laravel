<?php

namespace App\Models;

use App\Constants\StudentStatusConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'classroom_id',
        'created_by',
        'approved_by',
        'approved_at',
        'student_code',
        'name',
        'dob',
        'gender',
        'address',
        'parent_name',
        'parent_phone',
        'avatar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool
    {
        return $this->status === StudentStatusConstant::PENDING;
    }
}
