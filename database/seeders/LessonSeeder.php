<?php

namespace Database\Seeders;

use App\Constants\LessonConstant;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    protected const LESSON = [
        [
            'name' => 'Học về Lịch sử Laravel',
            'description' => 'Tìm hiểu về lịch sử của Laravel',
            'teacher_id' => 8,
        ],
        [
            'name' => 'Lập trình với Laravel',
            'description' => 'Tìm hiểu về lập trình với Laravel',
            'teacher_id' => 8,

        ],
        [
            'name' => 'Cơ sở dữ liệu với Laravel',
            'description' => 'Tìm hiểu về cơ sở dữ liệu với Laravel',
            'teacher_id' => 8,
        ],
    ];

    public function run(): void
    {
        foreach (self::LESSON as $lesson) {
            Lesson::updateOrCreate(
                [
                    'name' => $lesson['name'],
                    'description' => $lesson['description'],
                    'teacher_id' => $lesson['teacher_id'],
                ],
                [
                    'name' => $lesson['name'],
                    'description' => $lesson['description'],
                    'teacher_id' => $lesson['teacher_id'],
                ],
            );
        }
    }
}
