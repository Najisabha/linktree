<?php

namespace App\Support;

use App\Models\Page;
use Illuminate\Support\Facades\Storage;

class PageEditorConfig
{
    /**
     * @return array<string, mixed>
     */
    public static function for(?Page $page = null): array
    {
        $parsedGradient = PageCover::parseGradient(
            $page?->cover_type === 'gradient' ? $page?->cover_value : null
        );

        if (old('cover_type') === 'gradient') {
            $parsedGradient = [
                'direction' => old('gradient_direction', $parsedGradient['direction']),
                'color1' => old('gradient_color_1', $parsedGradient['color1']),
                'color2' => old('gradient_color_2', $parsedGradient['color2']),
            ];
        }

        return [
            'title' => old('title', $page?->title ?? ''),
            'bio' => old('bio', $page?->bio ?? ''),
            'coverType' => old('cover_type', $page?->cover_type ?? 'color'),
            'coverColor' => old('cover_color', $page?->cover_type === 'color' ? ($page?->cover_value ?? '#6366f1') : '#6366f1'),
            'gradientColor1' => old('gradient_color_1', $parsedGradient['color1']),
            'gradientColor2' => old('gradient_color_2', $parsedGradient['color2']),
            'gradientDirection' => old('gradient_direction', $parsedGradient['direction']),
            'directions' => PageCover::GRADIENT_DIRECTIONS,
            'backgroundColor' => old('background_color', $page?->theme?->background_color ?? '#ffffff'),
            'buttonColor' => old('button_color', $page?->theme?->button_color ?? '#000000'),
            'textColor' => old('text_color', $page?->theme?->text_color ?? '#000000'),
            'textSize' => (int) old('text_size', $page?->theme?->text_size ?? 16),
            'textStyle' => old('text_style', $page?->theme?->text_style ?? 'cairo'),
            'textBold' => (bool) old('text_bold', $page?->theme?->text_bold ?? false),
            'avatarUrl' => $page?->avatar ? Storage::url($page->avatar) : null,
            'avatarSize' => (int) old('avatar_size', $page?->avatar_size ?? 96),
            'coverImageUrl' => ($page?->cover_type === 'image' && $page?->cover_value) ? Storage::url($page->cover_value) : null,
            'coverVideoUrl' => ($page?->cover_type === 'video' && $page?->cover_value) ? Storage::url($page->cover_value) : null,
            'fontStacks' => collect(PageFonts::all())->mapWithKeys(fn ($font, $key) => [$key => $font['stack']])->all(),
            'links' => $page?->links
                ?->map(fn ($link) => [
                    'title' => $link->title,
                    'is_active' => $link->is_active,
                    'preset' => $link->presetIconKey(),
                    'button_color' => $link->button_color,
                    'text_color' => $link->text_color,
                    'text_style' => $link->text_style,
                ])->values()->all() ?? [],
        ];
    }
}
