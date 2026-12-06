<?php

namespace App\Livewire\Marketplace;

use App\Actions\Reservations\CreateReservationAction;
use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public FoodListing $listing;
    public int $quantity = 1;

    public function mount(FoodListing $listing): void
    {
        $this->listing = $listing->load(['vendor', 'foodCategory']);
    }

    public function increment(): void
    {
        if ($this->quantity < $this->listing->quantity) {
            $this->quantity++;
        }
    }

    public function decrement(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function reserve(CreateReservationAction $action): void
    {
        $user = auth()->user();

        if (! $user) {
            $this->redirectRoute('login');
            return;
        }

        if (! $user->isStudent()) {
            session()->flash('error', 'Only student accounts can make food reservations.');
            return;
        }

        $action->handle($user, $this->listing->id, $this->quantity);

        session()->flash('status', 'Reservation confirmed! Please collect before the pickup deadline.');

        $this->redirectRoute('student.reservations.index', navigate: true);
    }

    public function render(): View
    {
        $unitPrice = (float) $this->listing->discounted_price;
        $totalPrice = round($unitPrice * $this->quantity, 2);

        return view('livewire.marketplace.show', [
            'totalPrice' => $totalPrice,
        ]);
    }
}
