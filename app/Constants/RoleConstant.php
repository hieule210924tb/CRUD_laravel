<?php

namespace App\Constants;

class RoleConstant
{
    public const PRINCIPAL = 'principal';
    public const TEACHER = 'teacher';

    public const LABELS = [
        self::PRINCIPAL => 'Hiệu trưởng',
        self::TEACHER => 'Giáo viên',
    ];

    public static function all(): array
    {
        return [self::PRINCIPAL, self::TEACHER];
    }

    public static function label(string $code): string
    {
        return self::LABELS[$code] ?? $code;
    }
}
