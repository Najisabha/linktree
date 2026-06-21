<?php

namespace App\Support;

class LinkIcons
{
    public const PREFIX = 'preset:';

    /**
     * @return array<string, array{label: string, color: string}>
     */
    public static function all(): array
    {
        return [
            'globe' => ['label' => 'Website', 'color' => '#6366f1'],
            'email' => ['label' => 'Email', 'color' => '#ef4444'],
            'phone' => ['label' => 'Phone', 'color' => '#22c55e'],
            'whatsapp' => ['label' => 'WhatsApp', 'color' => '#25D366'],
            'telegram' => ['label' => 'Telegram', 'color' => '#229ED9'],
            'instagram' => ['label' => 'Instagram', 'color' => '#E4405F'],
            'facebook' => ['label' => 'Facebook', 'color' => '#1877F2'],
            'x' => ['label' => 'X', 'color' => '#000000'],
            'tiktok' => ['label' => 'TikTok', 'color' => '#000000'],
            'youtube' => ['label' => 'YouTube', 'color' => '#FF0000'],
            'snapchat' => ['label' => 'Snapchat', 'color' => '#FFFC00'],
            'linkedin' => ['label' => 'LinkedIn', 'color' => '#0A66C2'],
            'github' => ['label' => 'GitHub', 'color' => '#181717'],
            'spotify' => ['label' => 'Spotify', 'color' => '#1DB954'],
            'apple' => ['label' => 'Apple', 'color' => '#000000'],
            'google-play' => ['label' => 'Google Play', 'color' => '#414141'],
            'pinterest' => ['label' => 'Pinterest', 'color' => '#BD081C'],
            'discord' => ['label' => 'Discord', 'color' => '#5865F2'],
            'shop' => ['label' => 'Store', 'color' => '#f59e0b'],
            'location' => ['label' => 'Location', 'color' => '#ec4899'],
        ];
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function encode(string $key): string
    {
        return self::PREFIX.$key;
    }

    public static function isPreset(?string $value): bool
    {
        return $value !== null && str_starts_with($value, self::PREFIX);
    }

    public static function decode(?string $value): ?string
    {
        if (! self::isPreset($value)) {
            return null;
        }

        $key = substr($value, strlen(self::PREFIX));

        return array_key_exists($key, self::all()) ? $key : null;
    }
}
