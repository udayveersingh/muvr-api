<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'Delivery',
                'slug' => 'delivery',
                'icon' => '🚚',
                'active' => true
            ],
            [
                'name' => 'Moving',
                'slug' => 'moving',
                'icon' => '📦',
                'active' => true
            ],
            [
                'name' => 'Junk Removal',
                'slug' => 'junk-removal',
                'icon' => '🗑️',
                'active' => true
            ]
        ]);
    }
}
