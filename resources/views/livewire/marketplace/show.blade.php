<div class="max-w-5xl mx-auto flex flex-col gap-6">

    <flux:button
        href="{{ route('marketplace.index') }}"
        variant="subtle"
        icon="chevron-left"
        class="self-start"
        wire:navigate
    >

    </flux:button>

    @if (session('error'))
        <div class="p-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-900/30 dark:text-red-400">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <div class="lg:col-span-5 flex flex-col gap-6">

            <div class="h-64 sm:h-80 overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-800">
                @if ($listing->image_path)
                    <img
                        src="{{ asset('storage/' . $listing->image_path) }}"
                        alt="{{ $listing->food_name }}"
                        class="w-full h-full object-cover object-center"
                    >
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-emerald-100 via-zinc-100 to-amber-100 dark:from-zinc-800 dark:via-zinc-900 dark:to-emerald-950">
                        <flux:icon
                            name="utensils"
                            class="size-16 text-emerald-600/60 dark:text-emerald-400/60"
                        />
                        <span class="mt-3 text-sm font-medium text-zinc-500 dark:text-zinc-400">
                            No image available
                        </span>
                    </div>
                @endif
            </div>

            <div class="p-5 border rounded-2xl border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 flex flex-col gap-3">

                <div class="flex items-center gap-2">
                    <flux:icon
                        name="building-storefront"
                        class="size-5 text-emerald-600 dark:text-emerald-400"
                    />
                    <flux:heading size="md">
                        {{ $listing->vendor?->business_name ?? 'Campus Vendor' }}
                    </flux:heading>
                </div>

                <div class="text-xs text-zinc-600 dark:text-zinc-300 flex flex-col gap-1.5 pt-2 border-t border-zinc-100 dark:border-zinc-700">
                    <div>
                        <strong>Location:</strong>
                        {{ $listing->vendor?->location ?? 'Campus Canteen' }}
                    </div>
                    <div>
                        <strong>Contact:</strong>
                        {{ $listing->vendor?->contact_number ?? 'N/A' }}
                    </div>
                    <div>
                        <strong>Payment:</strong>
                        Pay in person upon collection at the stall counter
                    </div>
                </div>

            </div>
        </div>

        <div class="lg:col-span-7 flex flex-col gap-6">

            <div>
                <span class="inline-block px-3 py-1 bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 text-xs font-bold uppercase rounded-md mb-2">
                    {{ $listing->foodCategory?->name ?? 'Surplus Meal' }}
                </span>

                <flux:heading size="2xl" level="1">
                    {{ $listing->food_name ?? $listing->name }}
                </flux:heading>

                @if ($listing->description)
                    <p class="mt-2 text-zinc-600 dark:text-zinc-300 text-sm leading-relaxed">
                        {{ $listing->description }}
                    </p>
                @endif
            </div>

            <div class="p-4 bg-zinc-50 dark:bg-zinc-900 border rounded-xl border-zinc-200 dark:border-zinc-700 flex items-center justify-between gap-4">

                <div class="flex items-center gap-2">
                    <flux:icon
                        name="clock"
                        class="size-5 text-amber-600 dark:text-amber-400"
                    />
                    <div>
                        <div class="text-xs text-zinc-500">Collect today before</div>
                        <div class="font-bold text-sm text-zinc-800 dark:text-zinc-200">
                            {{ $listing->pickup_deadline?->copy()->timezone('Asia/Kuala_Lumpur')->format('M j, Y g:i A') }}
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <div class="text-xs text-zinc-500">Stock available</div>
                    <div class="font-bold text-sm text-emerald-600 dark:text-emerald-400">
                        {{ $listing->quantity }} portions
                    </div>
                </div>

            </div>

            <div class="p-6 border-2 border-emerald-500/40 rounded-2xl bg-white dark:bg-zinc-800 shadow-sm flex flex-col gap-6">

                <div>
                    <flux:heading size="lg">Reserve your portion</flux:heading>
                    <flux:subheading>
                        {{ $listing->quantity }} units are currently available.
                    </flux:subheading>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="p-4 bg-zinc-50 dark:bg-zinc-900/60 rounded-xl border border-zinc-200 dark:border-zinc-700">
                        <div class="text-xs text-zinc-500 mb-1">UNIT PRICE</div>
                        <div class="flex items-baseline gap-2 flex-wrap">
                            <span class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">
                                RM {{ number_format($listing->discounted_price, 2) }}
                            </span>
                            <span class="text-sm text-zinc-400 line-through">
                                RM {{ number_format($listing->original_price, 2) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4 bg-zinc-50 dark:bg-zinc-900/60 rounded-xl border border-zinc-200 dark:border-zinc-700 flex flex-col justify-between">
                        <div class="text-xs text-zinc-500 mb-1">QUANTITY</div>
                        <div class="flex items-center gap-3">
                            <flux:button
                                type="button"
                                size="sm"
                                variant="subtle"
                                wire:click="decrement"
                                :disabled="$quantity <= 1"
                            >
                                -
                            </flux:button>

                            <span class="font-bold text-lg text-zinc-900 dark:text-zinc-100 min-w-6 text-center">
                                {{ $quantity }}
                            </span>

                            <flux:button
                                type="button"
                                size="sm"
                                variant="subtle"
                                wire:click="increment"
                                :disabled="$quantity >= $listing->quantity"
                            >
                                +
                            </flux:button>
                        </div>
                    </div>

                </div>

                <div class="p-4 bg-zinc-900 text-white dark:bg-zinc-950 rounded-xl flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs text-zinc-400 uppercase tracking-wider">
                            Reservation total
                        </div>
                        <div class="text-xs text-zinc-400">
                            {{ $quantity }} portion(s) × RM {{ number_format($listing->discounted_price, 2) }}
                        </div>
                    </div>

                    <div class="text-2xl font-black text-emerald-400">
                        RM {{ number_format($totalPrice, 2) }}
                    </div>
                </div>

                <flux:button
                    type="button"
                    variant="primary"
                    class="w-full py-3"
                    wire:click="reserve"
                    :disabled="$listing->quantity < 1 || $listing->isExpired()"
                >
                    {{ $listing->quantity < 1 ? 'Out of Stock' : ($listing->isExpired() ? 'Listing Expired' : 'Confirm Food Reservation') }}
                </flux:button>

                <p class="text-xs text-center text-zinc-500">
                    Pay in person upon collection at the stall counter. No online payment required.
                </p>

            </div>
        </div>

    </div>
</div>
