<?php

namespace App\Constants;

class FileConstant
{
    public const DISK = 'public';

    public const PATH_USER_AVATAR = 'avatars/users';
    public const PATH_STUDENT_AVATAR = 'avatars/students';
    public const PATH_LESSON_FILE = 'lessons';

    public const MAX_IMAGE_SIZE_KB = 2048;
    public const IMAGE_MIMES = 'jpg,jpeg,png';

    public static function imageRule(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:' . self::IMAGE_MIMES,
            'max:' . self::MAX_IMAGE_SIZE_KB,
        ];
    }
}
