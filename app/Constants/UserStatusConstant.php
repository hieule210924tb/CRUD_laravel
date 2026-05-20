<?php

namespace App\Constants;

class UserStatusConstant
{
    public const PENDING = 'pending';
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';

    public const LABELS = [
        self::PENDING => 'Chờ duyệt',
        self::ACTIVE => 'Đang hoạt động',
        self::INACTIVE => 'Đã khóa',
    ];

    public const BADGES = [
        self::PENDING => 'warning',
        self::ACTIVE => 'success',
        self::INACTIVE => 'secondary',
    ];

    public static function all(): array
    {
        return [self::PENDING, self::ACTIVE, self::INACTIVE];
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
