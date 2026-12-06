<?php

namespace App\Policies;

use App\Models\FoodListing;
use App\Models\User;

class FoodListingPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['student', 'vendor', 'admin'], true);
    }

    public function view(User $user, FoodListing $foodListing): bool
    {
        return in_array($user->role, ['student', 'vendor', 'admin'], true);
    }

    public function create(User $user): bool
    {
        return $user->isVendor() || $user->isAdmin();
    }

    public function update(User $user, FoodListing $foodListing): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isVendor()) {
            return false;
        }

        return $foodListing->vendor_id !== null && $user->vendor?->id === $foodListing->vendor_id;
    }

    public function delete(User $user, FoodListing $foodListing): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isVendor()) {
            return false;
        }

        return $foodListing->vendor_id !== null && $user->vendor?->id === $foodListing->vendor_id;
    }
}
