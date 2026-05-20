<?php

namespace App\Constants;

class StudentStatusConstant
{
    public const PENDING = 'pending';
    public const ACTIVE = 'active';
    public const TRANSFERRED = 'transferred';
    public const GRADUATED = 'graduated';

    public const LABELS = [
        self::PENDING => 'Chờ duyệt',
        self::ACTIVE => 'Đang học',
        self::TRANSFERRED => 'Đã chuyển trường',
        self::GRADUATED => 'Đã tốt nghiệp',
    ];

    public const BADGES = [
        self::PENDING => 'warning',
        self::ACTIVE => 'success',
        self::TRANSFERRED => 'secondary',
        self::GRADUATED => 'info',
    ];

    public static function all(): array
    {
        return [self::PENDING, self::ACTIVE, self::TRANSFERRED, self::GRADUATED];
    }

    public static function label(string $code): string
    {
        return self::LABELS[$code] ?? $code;
    }

    public static function badge(string $code): string
    {
        return self::BADGES[$code] ?? 'secondary';
    }
}
