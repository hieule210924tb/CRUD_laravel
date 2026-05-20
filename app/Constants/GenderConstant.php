<?php

namespace App\Constants;

class GenderConstant
{
    public const MALE = 'male';
    public const FEMALE = 'female';
    public const OTHER = 'other';

    public const LABELS = [
        self::MALE => 'Nam',
        self::FEMALE => 'Nữ',
        self::OTHER => 'Khác',
    ];

    public static function all(): array
    {
        return [self::MALE, self::FEMALE, self::OTHER];
    }

    public static function label(string $code): string
    {
        return self::LABELS[$code] ?? $code;
    }
}
