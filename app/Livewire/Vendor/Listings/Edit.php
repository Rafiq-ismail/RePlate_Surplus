<?php

namespace App\Livewire\Vendor\Listings;

use App\Actions\FoodListings\UpdateFoodListingAction;
use App\Http\Requests\UpdateFoodListingRequest;
use App\Models\FoodCategory;
use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Edit extends Component
{
    public FoodListing $listing;

    public string $food_name = '';
    public string $category_id = '';
    public string $description = '';
    public string $original_price = '';
    public string $discounted_price = '';
    public int $quantity = 0;
    public string $pickup_deadline = '';
    public string $status = 'available';

    public function mount(FoodListing $listing): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User && ($user->isAdmin() || ($user->isVendor() && $user->vendor?->id === $listing->vendor_id)), 403);

        $this->listing = $listing;
        $this->food_name = (string) ($listing->food_name ?? $listing->name);
        $this->category_id = (string) ($listing->category_id ?? '');
        $this->description = (string) ($listing->description ?? '');
        $this->original_price = (string) $listing->original_price;
        $this->discounted_price = (string) $listing->discounted_price;
        $this->quantity = (int) $listing->quantity;

        $this->pickup_deadline = $listing->pickup_deadline
            ? $listing->pickup_deadline->copy()->timezone('Asia/Kuala_Lumpur')->format('Y-m-d\TH:i')
            : '';

        $this->status = (string) $listing->status;
    }

    public function submit(UpdateFoodListingAction $action): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $rules = (new UpdateFoodListingRequest())->rules();
        $messages = (new UpdateFoodListingRequest())->messages();

        $validated = $this->validate($rules, $messages);

        $validated['pickup_deadline'] = \Carbon\Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $validated['pickup_deadline'],
            'Asia/Kuala_Lumpur'
        )->utc()->format('Y-m-d H:i:s');

        $action->handle($user, $this->listing, $validated);

        session()->flash('status', 'Food listing updated successfully!');

        $this->redirectRoute('vendor.listings.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.vendor.listings.edit', [
            'categories' => FoodCategory::query()->orderBy('name')->get(),
        ]);
    }
}
