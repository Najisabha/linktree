<?php

namespace App\Support;

class ReservedSlugs
{
    public const LIST = [
        'admin',
        'api',
        'dashboard',
        'go',
        'login',
        'logout',
        'register',
        'password',
        'profile',
        'up',
        'verify-email',
        'confirm-password',
        'forgot-password',
        'reset-password',
        'storage',
        'build',
    ];

    public static function all(): array
    {
        return self::LIST;
    }

    public static function isReserved(string $slug): bool
    {
        return in_array(strtolower($slug), self::LIST, true);
    }
}
