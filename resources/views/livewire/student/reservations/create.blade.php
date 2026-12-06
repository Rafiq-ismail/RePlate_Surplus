<div class="student-reserve-page mx-auto flex w-full max-w-3xl flex-col gap-6 p-6">
    <div>
        <flux:heading size="xl">
            Reserve <span class="student-reserve-title">Food</span>
        </flux:heading>
        <flux:text class="mt-2">Choose an available listing and the quantity you need.</flux:text>
    </div>

    @if (session('status'))
        <flux:callout variant="success">{{ session('status') }}</flux:callout>
    @endif

    <form wire:submit="submit" class="student-reserve-form flex flex-col gap-6">
        <flux:field>
            <flux:label class="!text-black">Food listing</flux:label>
            <flux:select wire:model="food_listing_id" placeholder="Select food">
                @foreach ($foodListings as $listing)
                    @php
                        $discountedPrice = (float) $listing->price * (100 - (float) $listing->discount_percentage) / 100;
                    @endphp
                    <option value="{{ $listing->id }}">
                        {{ $listing->name }} — {{ number_format($discountedPrice, 2) }} ({{ $listing->quantity_available }} available)
                    </option>
                @endforeach
            </flux:select>
            <flux:error name="food_listing_id" />
        </flux:field>

        @if ($foodListings->isEmpty())
            <flux:callout>No food listings are currently available to reserve.</flux:callout>
        @endif

        <flux:field>
            <flux:label class="!text-black">Quantity</flux:label>
            <flux:input type="number" min="1" wire:model="quantity" />
            <flux:error name="quantity" />
        </flux:field>

        <div class="flex items-center gap-3">
            <flux:button type="submit" variant="primary" :disabled="$foodListings->isEmpty()">
                Reserve Food
            </flux:button>
            <flux:button :href="route('student.reservations.index')" wire:navigate variant="ghost" class="!text-black">
                Cancel
            </flux:button>
        </div>
    </form>
</div>
