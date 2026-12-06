<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'vendor']),
            'business_name' => fake()->company() . ' Cafeteria',
            'location' => 'Canteen ' . fake()->randomElement(['A', 'B', 'C', 'Student Centre']) . ', Stall #' . fake()->numberBetween(1, 10),
            'contact_number' => '01' . fake()->numberBetween(1, 9) . '-' . fake()->numerify('#######'),
        ];
    }
}
