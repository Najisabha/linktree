<?php

namespace App\Support;

class PageCover
{
    public const GRADIENT_DIRECTIONS = [
        'to-b' => 'to bottom',
        'to-t' => 'to top',
        'to-r' => 'to right',
        'to-l' => 'to left',
        'to-br' => 'to bottom right',
        'to-bl' => 'to bottom left',
    ];

    public static function buildGradient(string $direction, string $color1, string $color2): string
    {
        $cssDirection = self::GRADIENT_DIRECTIONS[$direction] ?? self::GRADIENT_DIRECTIONS['to-br'];

        return sprintf(
            'linear-gradient(%s, %s 0%%, %s 100%%)',
            $cssDirection,
            self::normalizeHex($color1),
            self::normalizeHex($color2)
        );
    }

    /**
     * @return array{direction: string, color1: string, color2: string}
     */
    public static function parseGradient(?string $value): array
    {
        $defaults = [
            'direction' => 'to-br',
            'color1' => '#667eea',
            'color2' => '#764ba2',
        ];

        if (! $value || ! str_contains($value, 'gradient')) {
            return $defaults;
        }

        if (preg_match('/linear-gradient\(([^,]+),\s*(#[0-9a-fA-F]{3,8})\s*0%?,\s*(#[0-9a-fA-F]{3,8})/', $value, $matches)) {
            $cssDirection = trim($matches[1]);
            $direction = array_search($cssDirection, self::GRADIENT_DIRECTIONS, true) ?: 'to-br';

            return [
                'direction' => $direction,
                'color1' => self::normalizeHex($matches[2]),
                'color2' => self::normalizeHex($matches[3]),
            ];
        }

        return $defaults;
    }

    public static function normalizeHex(string $color): string
    {
        $color = trim($color);

        if (! str_starts_with($color, '#')) {
            $color = '#'.$color;
        }

        if (strlen($color) === 4) {
            return '#'.str_repeat($color[1], 2).str_repeat($color[2], 2).str_repeat($color[3], 2);
        }

        return strtolower($color);
    }
}
