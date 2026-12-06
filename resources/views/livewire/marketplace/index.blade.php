<div class="flex flex-col gap-8">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between p-6 bg-gradient-to-r from-emerald-900/10 via-zinc-900/5 to-transparent border rounded-2xl border-emerald-500/20">
        <div>
            <div class="text-xs font-semibold tracking-wider uppercase text-emerald-600 dark:text-emerald-400 mb-1">
                Save good food from going to waste
            </div>
            <flux:heading size="2xl" level="1">
                Campus Food Rescue & Surplus Marketplace
            </flux:heading>
            <flux:subheading>
                Reserve affordable surplus meals from campus vendors and collect them before closing time.
            </flux:subheading>
        </div>

        <div class="flex flex-col items-center justify-center px-6 py-4 bg-white dark:bg-zinc-800 border rounded-xl border-zinc-200 dark:border-zinc-700 shadow-sm text-center">
            <span class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">
                {{ $totalAvailable }}
            </span>
            <span class="text-xs text-zinc-500 font-medium">available today</span>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-4 p-4 bg-zinc-50 dark:bg-zinc-900/60 border rounded-xl border-zinc-200 dark:border-zinc-800">

        <flux:field>
            <flux:label class="text-xs">Category</flux:label>
            <flux:select wire:model.live="categoryId">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </flux:select>
        </flux:field>

        <flux:field class="sm:col-span-2">
            <flux:label class="text-xs">Search listings</flux:label>
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Search by food name or stall..."
                icon="magnifying-glass"
            />
        </flux:field>

        <flux:field>
            <flux:label class="text-xs">Sort by</flux:label>
            <flux:select wire:model.live="sortBy">
                <option value="recommended">Recommended (Ending Soon)</option>
                <option value="price_asc">Price: Low to High</option>
                <option value="price_desc">Price: High to Low</option>
            </flux:select>
        </flux:field>
    </div>

    @if ($listings->isEmpty())

        <div class="flex flex-col items-center justify-center p-16 text-center border border-dashed rounded-2xl border-zinc-300 dark:border-zinc-700">
            <flux:icon name="shopping-bag" class="size-16 text-zinc-400 mb-4" />
            <flux:heading size="xl">
                No surplus food listings match your criteria
            </flux:heading>
            <flux:subheading class="mb-4">
                Check back later before stall closing hours or clear your search filters.
            </flux:subheading>
            <flux:button
                wire:click="$set('search', ''); $set('categoryId', '');"
                variant="subtle"
            >
                Clear Filters
            </flux:button>
        </div>

    @else

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach ($listings as $listing)

                <div
                    wire:key="marketplace-listing-{{ $listing->id }}"
                    class="marketplace-card flex flex-col justify-between overflow-hidden bg-white dark:bg-zinc-800 border rounded-2xl border-zinc-200 dark:border-zinc-700 shadow-sm hover:shadow-md transition"
                >

                    <div
                        class="relative w-full overflow-hidden bg-zinc-100 dark:bg-zinc-900"
                        style="width: 100%; height: 220px; min-height: 220px; max-height: 220px; flex: 0 0 220px;"
                    >
                        @if ($listing->image_path)
                            <img
                                src="{{ asset('storage/' . $listing->image_path) }}"
                                alt="{{ $listing->food_name }}"
                                loading="lazy"
                                style="display: block; width: 100%; height: 220px; min-height: 220px; max-height: 220px; object-fit: cover; object-position: center;"
                            >
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-emerald-100 via-zinc-100 to-amber-100 dark:from-zinc-800 dark:via-zinc-900 dark:to-emerald-950">
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 p-5 flex flex-col justify-between gap-4">

                        <div>
                            <flux:heading size="lg" class="text-zinc-900 dark:text-zinc-100 mb-1">
                                {{ $listing->food_name ?? $listing->name }}
                            </flux:heading>

                            <div class="text-xs text-zinc-500 mb-3 flex items-center gap-1">
                                <flux:icon name="building-storefront" class="size-3.5" />
                                <span>{{ $listing->vendor?->business_name ?? 'Campus Vendor' }}</span>
                                @if ($listing->vendor?->location)
                                    <span>• {{ $listing->vendor->location }}</span>
                                @endif
                            </div>

                            @if ($listing->description)
                                <p class="text-sm text-zinc-600 dark:text-zinc-300 line-clamp-2">
                                    {{ $listing->description }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-zinc-100 dark:border-zinc-700/50 flex flex-col gap-2">

                            <div class="flex items-baseline justify-between gap-2">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    <span class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                                        RM {{ number_format($listing->discounted_price, 2) }}
                                    </span>
                                    <span class="text-sm text-zinc-400 line-through">
                                        RM {{ number_format($listing->original_price, 2) }}
                                    </span>
                                </div>

                                <span class="text-xs font-medium text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/40 px-2 py-0.5 rounded whitespace-nowrap">
                                    {{ $listing->quantity }} units left
                                </span>
                            </div>

                            <div class="text-xs text-zinc-500 flex items-center gap-1">
                                <flux:icon name="clock" class="size-3.5" />
                                <span>
                                    Pickup before:
                                    <strong>
                                        {{ $listing->pickup_deadline?->copy()->timezone('Asia/Kuala_Lumpur')->format('g:i A') ?? 'Closing' }}
                                    </strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-zinc-50/50 dark:bg-zinc-900/30 border-t border-zinc-100 dark:border-zinc-700/50">
                        <flux:button
                            href="{{ route('marketplace.show', $listing->id) }}"
                            variant="primary"
                            class="w-full"
                            wire:navigate
                        >
                            View & Reserve
                        </flux:button>
                    </div>

                </div>

            @endforeach

        </div>

    @endif

</div>
