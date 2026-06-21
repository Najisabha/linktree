<?php

namespace Database\Factories;

use App\Models\Link;
use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Link>
 */
class LinkFactory extends Factory
{
    protected $model = Link::class;

    public function definition(): array
    {
        return [
            'page_id' => Page::factory(),
            'title' => fake()->words(2, true),
            'url' => fake()->url(),
            'position' => 0,
            'clicks' => 0,
            'is_active' => true,
        ];
    }
}
