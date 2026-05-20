<?php

namespace App\Constants;

class LessonConstant
{
    public const LEARNED = 'learned';
    public const NOT_LEARNED = 'notLearned';

    public const LABELS = [
        self::LEARNED => 'Đã học',
        self::NOT_LEARNED => 'Chưa học',
    ];

    public static function all(): array
    {
        return [self::LEARNED, self::NOT_LEARNED];
    }

    public static function label(string $code): string
    {
        return self::LABELS[$code] ?? $code;
    }
}
