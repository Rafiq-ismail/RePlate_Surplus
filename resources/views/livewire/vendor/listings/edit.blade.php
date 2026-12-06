<div class="max-w-2xl mx-auto flex flex-col gap-6"
    x-data="{
        orig: $wire.entangle('original_price'),
        disc: $wire.entangle('discounted_price'),
        get savings() {
            let o = parseFloat(this.orig) || 0;
            let d = parseFloat(this.disc) || 0;
            return o > d ? (o - d).toFixed(2) : '0.00';
        },
        get percentage() {
            let o = parseFloat(this.orig) || 0;
            let d = parseFloat(this.disc) || 0;
            return o > 0 && d <= o ? Math.round(((o - d) / o) * 100) : 0;
        }
    }"
>
    <div>
        <flux:button href="{{ route('vendor.listings.index') }}" variant="subtle" icon="chevron-left" class="mb-4" wire:navigate>
            Back to my listings
        </flux:button>
        <flux:heading size="xl" level="1">Edit <span class="student-reservation-title"> Surplus Food Listing</flux:heading>
        <flux:subheading>Update portions remaining, adjust discounted pricing, or change listing status.</flux:subheading>
    </div>

    <form wire:submit="submit" class="vendor-create-form flex flex-col gap-6 p-6 rounded-xl">
        <flux:fieldset>
            <flux:legend class="!text-black">Edit Food Item</flux:legend>

            <div class="mt-4 flex flex-col gap-4">
                <flux:field>
                    <flux:label class="!text-black">Food Item Name</flux:label>
                    <flux:input wire:model="food_name" />
                    <flux:error name="food_name" />
                </flux:field>

                <flux:field>
                    <flux:label class="!text-black">Food Category</flux:label>
                    <flux:select wire:model="category_id">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </flux:select>
                    <flux:error name="category_id" />
                </flux:field>

                <flux:field>
                    <flux:label class="!text-black">Description</flux:label>
                    <flux:textarea wire:model="description" rows="3" />
                    <flux:error name="description" />
                </flux:field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label class="!text-black">Original Price (RM)</flux:label>
                        <flux:input wire:model="original_price" type="number" step="0.50" min="0" />
                        <flux:error name="original_price" />
                    </flux:field>

                    <flux:field>
                        <flux:label class="!text-black">Discounted Price (RM)</flux:label>
                        <flux:input wire:model="discounted_price" type="number" step="0.50" min="0" />
                        <flux:error name="discounted_price" />
                    </flux:field>
                </div>

                <div x-show="percentage > 0" class="p-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-lg text-emerald-800 dark:text-emerald-300 text-sm flex items-center justify-between">
                    <span>Discount applied: <strong x-text="percentage + '% OFF'"></strong></span>
                    <span>Student saves: <strong x-text="'RM ' + savings"></strong></span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label class="!text-black">Remaining Quantity (Units)</flux:label>
                        <flux:input wire:model="quantity" type="number" min="0" />
                        <flux:error name="quantity" />
                    </flux:field>

                    <flux:field>
                        <flux:label class="!text-black">Pickup Deadline</flux:label>
                        <flux:input wire:model="pickup_deadline" type="datetime-local" />
                        <flux:error name="pickup_deadline" />
                    </flux:field>
                </div>

                <flux:field>
                    <flux:label class="!text-black">Status</flux:label>
                    <flux:select wire:model="status">
                        <option value="available">Available</option>
                        <option value="sold_out">Sold Out</option>
                        <option value="expired">Expired</option>
                    </flux:select>
                    <flux:error name="status" />
                </flux:field>
            </div>
        </flux:fieldset>

        <div class="flex items-center justify-end gap-3 pt-4 border-zinc-200 dark:border-zinc-700">
            <flux:button href="{{ route('vendor.listings.index') }}" variant="subtle" class="vendor-create-cancel" wire:navigate>
                Cancel
            </flux:button>
            <flux:button type="submit" variant="primary" class="vendor-primary-btn">
                Save Changes
            </flux:button>
        </div>
    </form>
</div>
