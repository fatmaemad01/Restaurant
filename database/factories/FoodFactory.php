<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'title' => $this->faker->words(2, true),
            'price' => $this->faker->randomFloat(2, 1, 100), // price between 1 and 100
            'image' => $this->faker->imageUrl(640, 480, 'food', true),
            'description' => $this->faker->sentence(),
        ];
    }
}
