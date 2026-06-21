<?php

namespace App\Support;

class PageFonts
{
    /**
     * @return array<string, array{label: string, stack: string}>
     */
    public static function all(): array
    {
        return [
            'cairo' => ['label' => 'Cairo', 'stack' => "'Cairo', sans-serif"],
            'tajawal' => ['label' => 'Tajawal', 'stack' => "'Tajawal', sans-serif"],
            'almarai' => ['label' => 'Almarai', 'stack' => "'Almarai', sans-serif"],
            'noto-sans-arabic' => ['label' => 'Noto Sans Arabic', 'stack' => "'Noto Sans Arabic', sans-serif"],
            'amiri' => ['label' => 'Amiri', 'stack' => "'Amiri', serif"],
            'ibm-plex-sans-arabic' => ['label' => 'IBM Plex Sans Arabic', 'stack' => "'IBM Plex Sans Arabic', sans-serif"],
            'rubik' => ['label' => 'Rubik', 'stack' => "'Rubik', sans-serif"],
            'poppins' => ['label' => 'Poppins', 'stack' => "'Poppins', sans-serif"],
            'inter' => ['label' => 'Inter', 'stack' => "'Inter', sans-serif"],
            'sans-serif' => ['label' => 'Sans Serif', 'stack' => 'sans-serif'],
        ];
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function stack(?string $key): string
    {
        if ($key && isset(self::all()[$key])) {
            return self::all()[$key]['stack'];
        }

        return self::all()['cairo']['stack'];
    }

    public static function bunnyFamilies(): string
    {
        return 'cairo:400,600,700|tajawal:400,600,700|almarai:400,700|noto-sans-arabic:400,600,700|amiri:400,700|ibm-plex-sans-arabic:400,600,700|rubik:400,600,700|poppins:400,600,700|inter:400,600,700';
    }
}
