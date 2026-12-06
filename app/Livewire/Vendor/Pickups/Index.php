<?php

namespace App\Livewire\Vendor\Pickups;

use App\Actions\Pickups\CollectPickupAction;
use App\Actions\Pickups\GeneratePickupAction;
use App\Models\Pickup;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public array $verificationCodes = [];

    public function generateCode(
        int $reservationId,
        GeneratePickupAction $action
    ): void {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && $user->isVendor() && $user->vendor,
            403
        );

        Gate::authorize('create', Pickup::class);

        $action->handle($user, $reservationId);

        session()->flash('status', 'Pickup verification code generated successfully.');
    }
    public function collect(
        int $pickupId,
        CollectPickupAction $action
    ): void {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && $user->isVendor() && $user->vendor,
            403
        );

        try {
            $this->validate([
                'verificationCodes.' . $pickupId => ['required', 'string', 'max:50'],
            ]);

            $pickup = Pickup::with('reservation.foodListing')->findOrFail($pickupId);

            Gate::authorize('update', $pickup);

            $action->handle(
                $user,
                $pickupId,
                $this->verificationCodes[$pickupId]
            );

            unset($this->verificationCodes[$pickupId]);

            session()->flash('status', 'Food collection verified successfully.');

        } catch (ValidationException $e) {
            $errorMessage = collect($e->errors())->flatten()->first();
            $errorMessage = strtolower($errorMessage ?? '');

            if (str_contains($errorMessage, 'deadline')) {
                session()->flash('error', 'Verification failed. The deadline has passed.');
            } elseif (str_contains($errorMessage, 'required')) {
                session()->flash('error', 'Verification failed. Please enter the verification code.');
            } else {
                session()->flash('error', 'Verification failed. Incorrect verification code.');
            }
        }
    }

    public function render(): View
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && $user->isVendor() && $user->vendor,
            403
        );

        Gate::authorize('viewAny', Pickup::class);

        $reservations = Reservation::query()
            ->whereHas('foodListing', function ($query) use ($user) {
                $query->where('vendor_id', $user->vendor->id);
            })
            ->with(['foodListing', 'user', 'pickup'])
            ->latest()
            ->get();

        return view('livewire.vendor.pickups.index', [
            'reservations' => $reservations,
        ]);
    }
}