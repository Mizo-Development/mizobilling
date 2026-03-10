<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'VPS Hosting', 'slug' => 'vps', 'description' => 'Virtual Private Servers with dedicated resources', 'sort_order' => 1],
            ['name' => 'Dedicated Servers', 'slug' => 'dedicated', 'description' => 'Bare-metal dedicated servers for maximum performance', 'sort_order' => 2],
            ['name' => 'Game Servers', 'slug' => 'game-servers', 'description' => 'High-performance game hosting', 'sort_order' => 3],
            ['name' => 'Web Hosting', 'slug' => 'web-hosting', 'description' => 'Shared and managed web hosting plans', 'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
