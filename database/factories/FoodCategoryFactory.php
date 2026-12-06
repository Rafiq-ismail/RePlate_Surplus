<?php

namespace Database\Factories;

use App\Models\FoodCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class FoodCategoryFactory extends Factory
{
    protected $model = FoodCategory::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Hot Meals',
                'Pastries & Bakery',
                'Vegetarian & Salad',
                'Beverages & Drinks',
                'Snacks & Desserts',
                'Sandwiches & Wraps',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}
