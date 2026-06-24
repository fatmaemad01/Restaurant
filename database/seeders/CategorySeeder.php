<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Breakfast',
            'Salads',
            'Fast Food',
            'Desserts',
            'Hot Drinks',
            'Cold Drinks',
            'Main Dishes',
            'Soups',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
