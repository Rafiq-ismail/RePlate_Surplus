<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancelReservationAction
{
    public function handle(User $student, int $reservationId): Reservation
    {
        if (! $student->isStudent()) {
            abort(403);
        }

        return DB::transaction(function () use ($student, $reservationId): Reservation {
            $reservation = Reservation::query()
                ->where('user_id', $student->id)
                ->whereKey($reservationId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($reservation->status !== ReservationStatus::Reserved) {
                throw ValidationException::withMessages([
                    'reservation' => 'Only active reservations can be cancelled.',
                ]);
            }

            $listing = $reservation->foodListing()
                ->lockForUpdate()
                ->firstOrFail();

            if (! $listing->pickup_deadline || $listing->pickup_deadline->isPast()) {
                throw ValidationException::withMessages([
                    'reservation' => 'Reservations cannot be cancelled after the pickup deadline.',
                ]);
            }

            // student 4 scope: prevent student from cancelling the reservation after the food is collected.
            if ($reservation->pickup()->whereNotNull('collected_at')->exists()) {
                throw ValidationException::withMessages([
                    'reservation' => 'Collected food cannot be cancelled.',
                ]);
            }

            // student 4 scope: quantity_available changed to quantity only (aligned with database)
            $listing->quantity += $reservation->quantity;
            $listing->save();

            $reservation->status = ReservationStatus::Cancelled;
            $reservation->save();

            return $reservation;
        });
    }
}
