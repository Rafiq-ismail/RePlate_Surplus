<?php

namespace App\Livewire\Vendor\Listings;

use App\Actions\FoodListings\DeleteFoodListingAction;
use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';
    public string $statusFilter = 'all';

    public function delete(int $listingId, DeleteFoodListingAction $action): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User && ($user->isVendor() || $user->isAdmin()), 403);

        $listing = FoodListing::query()->findOrFail($listingId);

        $action->handle($user, $listing);

        session()->flash('status', 'Food listing has been removed or archived.');
    }

    public function render(): View
    {
        $user = auth()->user();

        abort_unless($user instanceof User && ($user->isVendor() || $user->isAdmin()), 403);

        $query = FoodListing::query()
            ->with(['foodCategory', 'vendor'])
            ->latest();

        if ($user->isVendor() && $user->vendor) {
            $query->where('vendor_id', $user->vendor->id);
        }

        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('food_name', 'like', '%' . $this->search . '%')
                    ->orWhere('name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        return view('livewire.vendor.listings.index', [
            'listings' => $query->get(),
        ]);
    }
}
