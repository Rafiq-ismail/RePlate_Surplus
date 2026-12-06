<?php

namespace Database\Factories;

use App\Models\FoodCategory;
use App\Models\FoodListing;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class FoodListingFactory extends Factory
{
    protected $model = FoodListing::class;

    public function definition(): array
    {
        $original = fake()->randomFloat(2, 6.00, 18.00);
        $discountPct = fake()->randomElement([20, 30, 40, 50, 60]);
        $discounted = round($original * (100 - $discountPct) / 100, 2);

        return [
            'vendor_id' => Vendor::query()->inRandomOrder()->value('id'),
            'category_id' => FoodCategory::query()->inRandomOrder()->value('id'),

            'food_name' => fake()->randomElement([
                'Nasi Ayam Kunyit',
                'Assorted Fresh Pastries',
                'Vegetable Fried Rice',
                'Iced Lemon Tea & Bento',
                'Chicken Sandwich Box',
                'Curry Puff & Tea Bundle',
                'Mee Goreng Mamak',
                'Grilled Chicken Wrap',
            ]),

            'description' => fake()->paragraph(2),
            'original_price' => $original,
            'discounted_price' => $discounted,
            'quantity' => fake()->numberBetween(3, 15),
            'pickup_deadline' => now()->addHours(fake()->numberBetween(2, 6)),
            'status' => 'available',
        ];
    }
}