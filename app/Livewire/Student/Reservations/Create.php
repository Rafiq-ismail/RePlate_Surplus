<?php

namespace App\Livewire\Student\Reservations;

use App\Actions\Reservations\CreateReservationAction;
use App\Http\Requests\StoreReservationRequest;
use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Create extends Component
{
    public string $food_listing_id = '';

    public int $quantity = 1;

    public function submit(CreateReservationAction $action): void
    {
        $validated = $this->validate(StoreReservationRequest::reservationRules());
        $student = auth()->user();

        abort_unless($student instanceof User && $student->isStudent(), 403);

        $action->handle($student, (int) $validated['food_listing_id'], (int) $validated['quantity']);

        session()->flash('status', 'Your food has been reserved.');

        $this->redirectRoute('student.reservations.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.student.reservations.create', [
            'foodListings' => FoodListing::query()
                ->where('quantity', '>', 0)
                ->where('pickup_deadline', '>', now())
                ->orderBy('pickup_deadline')
                ->get(),
        ]);
    }
}
