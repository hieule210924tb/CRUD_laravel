<?php

namespace App\Models;

use App\Constants\StudentStatusConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'file_path',
        'status',
        'teacher_id'
    ];

    public function isLearned(): bool
    {
        return $this->status === LessonConstant::LEARNED;
    }

    public function isNotLearned(): bool
    {
        return $this->status === LessonConstant::NOT_LEARNED;
    }
}
