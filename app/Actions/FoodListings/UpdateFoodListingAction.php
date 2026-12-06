<?php

namespace App\Actions\FoodListings;

use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class UpdateFoodListingAction
{
    public function handle(User $user, FoodListing $listing, array $data): FoodListing
    {
        Gate::forUser($user)->authorize('update', $listing);

        $originalPrice = isset($data['original_price']) ? (float) $data['original_price'] : (float) $listing->original_price;
        $discountedPrice = isset($data['discounted_price']) ? (float) $data['discounted_price'] : (float) $listing->discounted_price;

        if ($discountedPrice > $originalPrice) {
            throw ValidationException::withMessages([
                'discounted_price' => 'The discounted price cannot be greater than the original price.',
            ]);
        }

        $quantity = isset($data['quantity']) ? (int) $data['quantity'] : (int) $listing->quantity;
        $status = $data['status'] ?? $listing->status;

        if ($quantity === 0 && $status === 'available') {
            $status = 'sold_out';
        }

        $discountPercentage = $originalPrice > 0
            ? round((($originalPrice - $discountedPrice) / $originalPrice) * 100, 2)
            : 0;

        return DB::transaction(function () use ($listing, $data, $originalPrice, $discountedPrice, $discountPercentage, $quantity, $status): FoodListing {
            $listing->update([
                'category_id' => $data['category_id'] ?? $listing->category_id,
                'food_name' => $data['food_name'] ?? $listing->food_name,
                'description' => array_key_exists('description', $data) ? $data['description'] : $listing->description,
                'original_price' => $originalPrice,
                'discounted_price' => $discountedPrice,
                'quantity' => $quantity,
                'pickup_deadline' => $data['pickup_deadline'] ?? $listing->pickup_deadline,
                'status' => $status,

                'name' => $data['food_name'] ?? $listing->name,
                'price' => $originalPrice,
                'discount_percentage' => $discountPercentage,
                'quantity_available' => $quantity,
            ]);

            return $listing->fresh();
        });
    }
}
