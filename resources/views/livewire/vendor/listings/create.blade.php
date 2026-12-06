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
            return o > 0 && d <= o
                ? Math.round(((o - d) / o) * 100)
                : 0;
        }
    }"
>
    <div>
        <flux:button
            href="{{ route('vendor.listings.index') }}"
            variant="subtle"
            icon="chevron-left"
            class="mb-4"
            wire:navigate
        >
            Back to my listings
        </flux:button>

        <flux:heading size="xl" level="1">
            Add New <span class="student-reservation-title">Surplus Food Listing</span>
        </flux:heading>

        <flux:subheading>
            Share today's surplus meals with campus students at discounted prices before closing time.
        </flux:subheading>
    </div>

    <form
        wire:submit="submit"
        class="vendor-create-form flex flex-col gap-6 p-6 rounded-xl"
    >
        <flux:fieldset>
            <flux:legend class="!text-black">
                Listing Details
            </flux:legend>

            <flux:description class="!text-black">
                All fields are required unless marked optional.
            </flux:description>

            <div class="mt-4 flex flex-col gap-4">

                <flux:field>
                    <flux:label class="!text-black">
                        Food Item Name
                    </flux:label>

                    <flux:input
                        class="vendor-create-input"
                        wire:model="food_name"
                        placeholder="e.g. Nasi Ayam Kunyit, Assorted Pastries..."
                    />

                    <flux:error name="food_name" />
                </flux:field>

                <flux:field>
                    <flux:label class="!text-black">
                        Food Category
                    </flux:label>

                    <flux:select
                        wire:model="category_id"
                        placeholder="Select a category"
                    >
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </flux:select>

                    <flux:error name="category_id" />
                </flux:field>

                <flux:field>
                    <flux:label class="!text-black">
                        Description (Optional)
                    </flux:label>

                    <flux:textarea
                        wire:model="description"
                        placeholder="Describe the ingredients, portions, or dietary info (Halal, Vegetarian, etc.)..."
                        rows="3"
                    />

                    <flux:error name="description" />
                </flux:field>

                <flux:field>
                    <flux:label class="!text-black">
                        Food Image
                    </flux:label>

                    <div class="relative">

                        @if ($food_image)
                            <div class="relative overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">

                                <img
                                    src="{{ $food_image->temporaryUrl() }}"
                                    alt="Food preview"
                                    class="w-full h-64 object-cover"
                                >

                                <button
                                    type="button"
                                    wire:click="$set('food_image', null)"
                                    class="absolute top-3 right-3 flex items-center justify-center w-9 h-9 rounded-full bg-black/70 text-white hover:bg-red-600 transition"
                                    title="Remove image"
                                >
                                    &times;
                                </button>

                                <div class="absolute bottom-0 inset-x-0 bg-black/60 text-white text-sm px-4 py-2">
                                    Image preview
                                </div>
                            </div>

                        @else
                            <label
                                for="food_image"
                                class="group flex flex-col items-center justify-center w-full h-52 rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 hover:border-amber-500 hover:bg-amber-50/50 transition cursor-pointer"
                            >
                                <div class="flex flex-col items-center justify-center text-center px-5">

                                    <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 mb-3 group-hover:scale-110 transition">
                                        <flux:icon name="camera" class="w-7 h-7" />
                                    </div>

                                    <p class="text-sm font-semibold text-gray-800">
                                        Upload Food Photo
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Click to browse your image
                                    </p>

                                    <p class="text-xs text-gray-400 mt-2">
                                        JPG, PNG or WEBP · Maximum 5MB
                                    </p>
                                </div>

                                <input
                                    id="food_image"
                                    type="file"
                                    wire:model="food_image"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="hidden"
                                >
                            </label>
                        @endif

                    </div>

                    <div
                        wire:loading
                        wire:target="food_image"
                        class="text-sm text-amber-600 mt-2"
                    >
                        Uploading image, please wait...
                    </div>

                    <flux:error name="food_image" />
                </flux:field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <flux:field>
                        <flux:label class="!text-black">
                            Original Price (RM)
                        </flux:label>

                        <flux:input
                            wire:model="original_price"
                            type="number"
                            step="0.50"
                            min="0"
                            placeholder="e.g. 10.00"
                        />

                        <flux:error name="original_price" />
                    </flux:field>

                    <flux:field>
                        <flux:label class="!text-black">
                            Discounted Price (RM)
                        </flux:label>

                        <flux:input
                            wire:model="discounted_price"
                            type="number"
                            step="0.50"
                            min="0"
                            placeholder="e.g. 5.00"
                        />

                        <flux:error name="discounted_price" />
                    </flux:field>

                </div>

                <div
                    x-show="percentage > 0"
                    x-cloak
                    class="p-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-lg text-emerald-800 dark:text-emerald-300 text-sm flex items-center justify-between"
                >
                    <span>
                        Discount applied:
                        <strong x-text="percentage + '% OFF'"></strong>
                    </span>

                    <span>
                        Student saves:
                        <strong x-text="'RM ' + savings"></strong>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <flux:field>
                        <flux:label class="!text-black">
                            Available Quantity (Portions)
                        </flux:label>

                        <flux:input
                            wire:model="quantity"
                            type="number"
                            min="1"
                            max="1000"
                        />

                        <flux:error name="quantity" />
                    </flux:field>

                    <flux:field>
                        <flux:label class="!text-black">
                            Pickup Deadline
                        </flux:label>

                        <flux:input
                            wire:model="pickup_deadline"
                            type="datetime-local"
                        />

                        <flux:error name="pickup_deadline" />
                    </flux:field>

                </div>

                <flux:field>
                    <flux:label class="!text-black">
                        Initial Status
                    </flux:label>

                    <flux:select wire:model="status">
                        <option value="available">
                            Available — publish immediately
                        </option>

                        <option value="sold_out">
                            Sold Out — hidden until restocked
                        </option>
                    </flux:select>

                    <flux:error name="status" />
                </flux:field>

            </div>
        </flux:fieldset>

        <div class="flex items-center justify-end gap-3 pt-4">

            <flux:button
                href="{{ route('vendor.listings.index') }}"
                variant="subtle"
                class="vendor-create-cancel"
                wire:navigate
            >
                Cancel
            </flux:button>

            <flux:button
                type="submit"
                variant="primary"
                class="vendor-primary-btn"
            >
                Publish Surplus Listing
            </flux:button>

        </div>
    </form>
</div>
