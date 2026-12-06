<?php

namespace App\Actions\FoodListings;

use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class DeleteFoodListingAction
{
    public function handle(User $user, FoodListing $listing): bool
    {
        Gate::forUser($user)->authorize('delete', $listing);

        return DB::transaction(function () use ($listing): bool {
            if ($listing->reservations()->exists()) {
                $listing->update([
                    'status' => 'expired',
                    'quantity' => 0,
                    'quantity_available' => 0,
                ]);

                return true;
            }

            return (bool) $listing->delete();
        });
    }
}
