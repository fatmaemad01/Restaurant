<?php

namespace Database\Seeders;

use App\Models\Foodchef;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChefSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $chefs = [
            [
                'name' => 'John Doe',
                'speciality' => 'Italian Cuisine',
                'image' => 'chefs/john.jpg',
            ],
            [
                'name' => 'Amira Said',
                'speciality' => 'Middle Eastern Dishes',
                'image' => 'chefs/amira.jpg',
            ],
            [
                'name' => 'Carlos Gomez',
                'speciality' => 'Mexican Street Food',
                'image' => 'chefs/carlos.jpg',
            ],
        ];

        foreach ($chefs as $chef) {
            Foodchef::create($chef);
        }
    }
}
