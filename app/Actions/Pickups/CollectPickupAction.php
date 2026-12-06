<?php

namespace App\Actions\Pickups;

use App\Models\Pickup;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// student 4 scope: verifies and records food collections
class CollectPickupAction
{
    public function handle(
        User $vendorUser,
        int $pickupId,
        string $verificationCode
    ): Pickup {
        abort_unless($vendorUser->isVendor() && $vendorUser->vendor, 403);

        return DB::transaction(function () use ($vendorUser, $pickupId, $verificationCode) {
            $pickup = Pickup::query()
                ->with('reservation.foodListing')
                ->lockForUpdate()
                ->findOrFail($pickupId);

            abort_unless(
                $pickup->reservation->foodListing->vendor_id === $vendorUser->vendor->id,
                403
            );

            if ($pickup->reservation->foodListing->pickup_deadline->isPast()) {
                throw ValidationException::withMessages([
                    'pickup' => 'The pickup deadline has passed. Collection is no longer allowed.',
                ]);
            }
            
            if (! hash_equals($pickup->verification_code, trim($verificationCode))) {
                throw ValidationException::withMessages([
                    'verificationCode' => 'The verification code is incorrect.',
                ]);
            }

            if ($pickup->collected_at !== null) {
                throw ValidationException::withMessages([
                    'pickup' => 'This food has already been collected.',
                ]);
            }

            $pickup->update([
                'collected_at' => now(),
            ]);

            return $pickup;
        });
    }
}