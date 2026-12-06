<?php

namespace App\Actions\FoodListings;

use App\Models\FoodListing;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class CreateFoodListingAction
{
    public function handle(User $user, array $data): FoodListing
    {
        Gate::forUser($user)->authorize('create', FoodListing::class);

        $vendorId = null;

        if ($user->isVendor()) {
            $vendor = $user->vendor;

            if (! $vendor) {
                $vendor = Vendor::query()->create([
                    'user_id' => $user->id,
                    'business_name' => $user->name . ' Stall',
                    'location' => 'Campus Canteen',
                    'contact_number' => '012-3456789',
                ]);
            }

            $vendorId = $vendor->id;
        } elseif ($user->isAdmin()) {
            $vendorId = $data['vendor_id'] ?? Vendor::query()->value('id');
        }

        if (! $vendorId) {
            throw ValidationException::withMessages([
                'food_name' => 'No vendor is available for this food listing.',
            ]);
        }

        $originalPrice = (float) $data['original_price'];
        $discountedPrice = (float) $data['discounted_price'];

        if ($discountedPrice > $originalPrice) {
            throw ValidationException::withMessages([
                'discounted_price' => 'The discounted price cannot be greater than the original price.',
            ]);
        }

        $discountPercentage = $originalPrice > 0
            ? round((($originalPrice - $discountedPrice) / $originalPrice) * 100, 2)
            : 0;

        $imagePath = null;

        if (! empty($data['food_image'])) {
            $imagePath = $data['food_image']->store('food-images', 'public');
        }

        try {
            return DB::transaction(function () use (
                $data,
                $vendorId,
                $originalPrice,
                $discountedPrice,
                $discountPercentage,
                $imagePath
            ): FoodListing {
                return FoodListing::query()->create([
                    'vendor_id' => $vendorId,
                    'category_id' => $data['category_id'],
                    'food_name' => $data['food_name'],
                    'description' => $data['description'] ?? null,
                    'image_path' => $imagePath,
                    'original_price' => $originalPrice,
                    'discounted_price' => $discountedPrice,
                    'quantity' => (int) $data['quantity'],
                    'pickup_deadline' => $data['pickup_deadline'],
                    'status' => $data['status'] ?? 'available',
                ]);
            });
        } catch (Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }
    }
}
