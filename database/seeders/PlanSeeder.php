<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(
            ['name' => 'Free'],
            [
                'price' => 0,
                'max_pages' => 1,
                'max_links' => 5,
                'analytics' => true,
            ]
        );

        Plan::updateOrCreate(
            ['name' => 'Premium'],
            [
                'price' => 9.99,
                'max_pages' => 5,
                'max_links' => 50,
                'analytics' => true,
            ]
        );
    }
}
