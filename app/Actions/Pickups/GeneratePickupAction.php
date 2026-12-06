<?php

namespace App\Actions\Pickups;

use App\Enums\ReservationStatus;
use App\Models\Pickup;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class GeneratePickupAction
{
    public function handle(User $vendorUser, int $reservationId): Pickup
    {
        abort_unless($vendorUser->isVendor() && $vendorUser->vendor, 403);

        return DB::transaction(function () use ($vendorUser, $reservationId) {
            $reservation = Reservation::query()
                ->with('foodListing')
                ->lockForUpdate()
                ->findOrFail($reservationId);

            abort_unless(
                $reservation->foodListing->vendor_id === $vendorUser->vendor->id,
                403
            );

            if ($reservation->status !== ReservationStatus::Reserved) {
                throw ValidationException::withMessages([
                    'reservation' => 'Only active reservations can receive pickup codes.',
                ]);
            }

            $existingPickup = $reservation->pickup;

            if ($existingPickup) {
                return $existingPickup;
            }

            do {
                $code = Str::upper(Str::random(8));
            } while (Pickup::where('verification_code', $code)->exists());

            return Pickup::create([
                'reservation_id' => $reservation->id,
                'verification_code' => $code,
            ]);
        });
    }
}