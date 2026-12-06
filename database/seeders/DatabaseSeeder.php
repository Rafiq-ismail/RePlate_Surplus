<?php

namespace Database\Seeders;

use App\Models\FoodCategory;
use App\Models\FoodListing;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Aina Rahman',
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Campus Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $vendorUser1 = User::query()->firstOrCreate(
            ['email' => 'vendor@example.com'],
            [
                'name' => 'Pak Mat (Vendor)',
                'password' => Hash::make('password'),
                'role' => 'vendor',
                'email_verified_at' => now(),
            ]
        );

        $vendor1 = Vendor::query()->firstOrCreate(
            ['user_id' => $vendorUser1->id],
            [
                'business_name' => 'Selera Cafeteria',
                'location' => 'Canteen A, Ground Floor',
                'contact_number' => '012-3456789',
            ]
        );

        $vendorUser2 = User::query()->firstOrCreate(
            ['email' => 'bakehouse@example.com'],
            [
                'name' => 'Auntie Mei (Bakehouse)',
                'password' => Hash::make('password'),
                'role' => 'vendor',
                'email_verified_at' => now(),
            ]
        );

        $vendor2 = Vendor::query()->firstOrCreate(
            ['user_id' => $vendorUser2->id],
            [
                'business_name' => 'Campus Bakehouse',
                'location' => 'Student Centre, Level 1',
                'contact_number' => '017-9876543',
            ]
        );
        
        $catHotMeals = FoodCategory::query()->firstOrCreate(
            ['name' => 'Hot Meals'],
            ['description' => 'Warm, freshly prepared cooked rice and noodle dishes.']
        );

        $catBakery = FoodCategory::query()->firstOrCreate(
            ['name' => 'Pastries & Bakery'],
            ['description' => 'Fresh buns, croissants, sandwiches, and artisanal pastries.']
        );

        $catVegetarian = FoodCategory::query()->firstOrCreate(
            ['name' => 'Vegetarian & Salad'],
            ['description' => 'Plant-based options and crisp fresh vegetable bowls.']
        );

        $catDrinks = FoodCategory::query()->firstOrCreate(
            ['name' => 'Beverages & Drinks'],
            ['description' => 'Fresh fruit juices, chilled teas, and specialty brews.']
        );

        $listingsData = [
            [
                'vendor_id' => $vendor1->id,
                'category_id' => $catHotMeals->id,
                'food_name' => 'Nasi Ayam Kunyit',
                'description' => 'Fragrant steamed rice served with turmeric-spiced chicken, seasonal vegetables, and our house sambal. Prepared fresh today and packed for easy collection.',
                'original_price' => 9.00,
                'discounted_price' => 4.50,
                'quantity' => 5,
                'pickup_deadline' => now()->addHours(3),
                'status' => 'available',
            ],
            [
                'vendor_id' => $vendor2->id,
                'category_id' => $catBakery->id,
                'food_name' => 'Assorted Fresh Pastries',
                'description' => 'A mystery box of 3 delicious baked goods from today including croissants, Danish pastries, and custard buns.',
                'original_price' => 7.50,
                'discounted_price' => 3.00,
                'quantity' => 8,
                'pickup_deadline' => now()->addHours(4),
                'status' => 'available',
            ],
            [
                'vendor_id' => $vendor1->id,
                'category_id' => $catVegetarian->id,
                'food_name' => 'Vegetable Fried Rice',
                'description' => 'Stir-fried jasmine rice with crisp mixed vegetables, tofu cubes, and light soy seasoning. 100% vegetarian friendly.',
                'original_price' => 6.00,
                'discounted_price' => 4.00,
                'quantity' => 3,
                'pickup_deadline' => now()->addHours(2),
                'status' => 'available',
            ],
            [
                'vendor_id' => $vendor1->id,
                'category_id' => $catDrinks->id,
                'food_name' => 'Iced Lemon Tea (Large)',
                'description' => 'Freshly brewed black tea infused with natural lemon slices and lightly sweetened.',
                'original_price' => 3.50,
                'discounted_price' => 1.50,
                'quantity' => 10,
                'pickup_deadline' => now()->addHours(5),
                'status' => 'available',
            ],
            [
                'vendor_id' => $vendor2->id,
                'category_id' => $catBakery->id,
                'food_name' => 'Chicken Sandwich Box',
                'description' => 'Two halves of wholemeal toasted bread packed with shredded roasted chicken, lettuce, tomato, and light mayo.',
                'original_price' => 7.00,
                'discounted_price' => 3.50,
                'quantity' => 4,
                'pickup_deadline' => now()->addHours(3),
                'status' => 'available',
            ],
            [
                'vendor_id' => $vendor1->id,
                'category_id' => $catBakery->id,
                'food_name' => 'Curry Puff Bundle (3 pcs)',
                'description' => 'Crispy spiral curry puffs stuffed with spiced potato and egg filling.',
                'original_price' => 5.00,
                'discounted_price' => 2.00,
                'quantity' => 6,
                'pickup_deadline' => now()->addHours(2),
                'status' => 'available',
            ],
        ];

        foreach ($listingsData as $data) {
            FoodListing::query()->firstOrCreate(
                [
                    'vendor_id' => $data['vendor_id'],
                    'food_name' => $data['food_name'],
                ],
                $data,
            );
        }
    }
}