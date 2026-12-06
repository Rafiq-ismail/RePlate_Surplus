<?php

namespace App\Livewire\Student\Reservations;

use App\Actions\Reservations\CancelReservationAction;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    #[Computed]
    public function reservations(): Collection
    {
        $student = auth()->user();

        abort_unless($student instanceof User && $student->isStudent(), 403);

        return $student->reservations()
            ->with(['foodListing', 'pickup'])
            ->latest()
            ->get();
    }

    public function cancel(int $reservationId, CancelReservationAction $action): void
    {
        $student = auth()->user();

        abort_unless($student instanceof User && $student->isStudent(), 403);

        $action->handle($student, $reservationId);

        unset($this->reservations);

        session()->flash('status', 'Your reservation has been cancelled.');
    }

    public function render(): View
    {
        return view('livewire.student.reservations.index');
    }
}
