<?php

namespace App\Policies;

use App\Models\Pickup;
use App\Models\User;
class PickupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isVendor() && $user->vendor !== null;
    }

    public function view(User $user, Pickup $pickup): bool
    {
        return $user->isVendor()
            && $user->vendor?->id === $pickup->reservation->foodListing->vendor_id;
    }

    public function create(User $user): bool
    {
        return $user->isVendor() && $user->vendor !== null;
    }

    public function update(User $user, Pickup $pickup): bool
    {
        return $this->view($user, $pickup);
    }

    public function delete(User $user, Pickup $pickup): bool
    {
        return $this->view($user, $pickup);
    }
}