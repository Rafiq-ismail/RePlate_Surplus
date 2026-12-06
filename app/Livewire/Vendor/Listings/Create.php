<?php

namespace App\Livewire\Vendor\Listings;

use App\Actions\FoodListings\CreateFoodListingAction;
use App\Http\Requests\StoreFoodListingRequest;
use App\Models\FoodCategory;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Create extends Component
{
    use WithFileUploads;

    public string $food_name = '';
    public string $category_id = '';
    public string $description = '';
    public string $original_price = '';
    public string $discounted_price = '';
    public int $quantity = 5;
    public string $pickup_deadline = '';
    public string $status = 'available';

    public $food_image = null;

    public function mount(): void
    {
        $this->pickup_deadline = now('Asia/Kuala_Lumpur')
            ->addHours(3)
            ->format('Y-m-d\TH:i');

        $firstCategory = FoodCategory::query()->first();

        if ($firstCategory) {
            $this->category_id = (string) $firstCategory->id;
        }
    }

    public function submit(CreateFoodListingAction $action): void
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User && ($user->isVendor() || $user->isAdmin()),
            403
        );

        $request = new StoreFoodListingRequest();

        $validated = $this->validate(
            $request->rules(),
            $request->messages()
        );

        $validated['pickup_deadline'] = \Carbon\Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $validated['pickup_deadline'],
            'Asia/Kuala_Lumpur'
        )->utc()->format('Y-m-d H:i:s');

        $action->handle($user, $validated);

        session()->flash(
            'status',
            'Food listing published successfully!'
        );

        $this->redirectRoute('vendor.listings.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.vendor.listings.create', [
            'categories' => FoodCategory::query()
                ->orderBy('name')
                ->get(),
        ]);
    }
}
