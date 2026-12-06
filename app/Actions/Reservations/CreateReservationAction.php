<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Http\Requests\StoreReservationRequest;
use App\Models\FoodListing;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateReservationAction
{
    public function handle(User $student, int $foodListingId, int $quantity): Reservation
    {
        if (! $student->isStudent()) {
            abort(403);
        }

        return DB::transaction(function () use ($student, $foodListingId, $quantity): Reservation {
            $listing = FoodListing::query()
                ->whereKey($foodListingId)
                ->lockForUpdate()
                ->firstOrFail();

            $errors = StoreReservationRequest::listingErrors($listing, $quantity);

            if ($quantity < 1) {
                $errors['quantity'] = 'The quantity must be at least one.';
            }

            if ($listing->quantity_available < 1) {
                $errors['food_listing_id'] = 'This food listing is out of stock.';
            }

            $originalPrice = (float) $listing->price;
            $discount = (float) $listing->discount_percentage;

            if (! is_finite($originalPrice) || $originalPrice < 0 || ! is_finite($discount) || $discount < 0 || $discount > 100) {
                $errors['food_listing_id'] = 'This food listing has invalid pricing and cannot be reserved.';
            }

            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }

            $unitPrice = round($originalPrice * (100 - $discount) / 100, 2);

            $listing->quantity -= $quantity;
            $listing->save();

            return Reservation::query()->create([
                'user_id' => $student->id,
                'food_listing_id' => $listing->id,
                'quantity' => $quantity,
                'total_price' => round($unitPrice * $quantity, 2),
                'status' => ReservationStatus::Reserved,
            ]);
        });
    }
}
