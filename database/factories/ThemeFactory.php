<?php

namespace Database\Factories;

use App\Models\Page;
use App\Models\Theme;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Theme>
 */
class ThemeFactory extends Factory
{
    protected $model = Theme::class;

    public function definition(): array
    {
        return [
            'page_id' => Page::factory(),
            'background_color' => '#ffffff',
            'button_color' => '#000000',
            'text_color' => '#111111',
            'text_size' => 16,
            'text_bold' => false,
            'text_style' => 'sans-serif',
        ];
    }
}
