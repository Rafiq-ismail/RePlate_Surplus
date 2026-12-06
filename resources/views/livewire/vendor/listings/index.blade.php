   <div
        class="flex flex-col gap-6"
        x-data="{
            showDeleteModal: false,
            deleteId: null,
            deleteName: ''
        }">

    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl" level="1">Vendor Surplus <span class="student-reservation-title"> Food Listings</flux:heading>
            <flux:subheading>Manage your surplus food inventory, track available quantities, and edit pricing.</flux:subheading>
        </div>

        <flux:button href="{{ route('vendor.listings.create') }}" variant="primary" icon="plus" wire:navigate>
            Add Surplus Food
        </flux:button>
    </div>

    @if (session('status'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-900/30 dark:text-green-400">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search food items..." icon="magnifying-glass" />

        <flux:select wire:model.live="statusFilter">
            <option value="all">All Statuses</option>
            <option value="available">Available</option>
            <option value="sold_out">Sold Out</option>
            <option value="expired">Expired</option>
        </flux:select>
    </div>

    @if ($listings->isEmpty())
        <div class="flex flex-col items-center justify-center p-12 text-center border border-dashed rounded-xl border-zinc-300 dark:border-zinc-700">
            <flux:icon name="shopping-bag" class="size-12 text-zinc-400 mb-3" />
            <flux:heading size="lg">No surplus food listings found</flux:heading>
            <flux:subheading class="mb-4">You haven't added any surplus food items yet or none match your filter.</flux:subheading>
            <flux:button href="{{ route('vendor.listings.create') }}" variant="primary" wire:navigate>
                Publish Your First Listing
            </flux:button>
        </div>
    @else
        <div class="overflow-x-auto border rounded-xl border-zinc-200 dark:border-zinc-700">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
                <thead class="vendor-listing-header">
                    <tr>
                        <th class="px-6 py-3 text-start font-semibold text-green-900">Food Item</th>
                        <th class="px-6 py-3 text-start font-semibold text-green-900">Category</th>
                        <th class="px-6 py-3 text-start font-semibold text-green-900">Pricing</th>
                        <th class="px-6 py-3 text-start font-semibold text-green-900">Stock Left</th>
                        <th class="px-6 py-3 text-start font-semibold text-green-900">Pickup Deadline</th>
                        <th class="px-6 py-3 text-start font-semibold text-green-900">Status</th>
                        <th class="px-6 py-3 text-end font-semibold text-green-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="vendor-listing-body divide-y divide-zinc-200">
                    @foreach ($listings as $listing)
                        <tr>
                            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                                <div>{{ $listing->food_name ?? $listing->name }}</div>
                                @if ($listing->description)
                                    <div class="text-xs text-zinc-500 truncate max-w-xs">{{ $listing->description }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                {{ $listing->foodCategory?->name ?? 'General' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-emerald-600 dark:text-emerald-400">
                                    RM {{ number_format($listing->discounted_price, 2) }}
                                </div>
                                <div class="text-xs text-zinc-400 line-through">
                                    RM {{ number_format($listing->original_price, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium {{ $listing->quantity > 0 ? 'text-zinc-900 dark:text-zinc-100' : 'text-red-500' }}">
                                    {{ $listing->quantity }} units
                                </span>
                            </td>
                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                
                                {{ $listing->pickup_deadline?->copy()->timezone('Asia/Kuala_Lumpur')->format('M j, Y g:i A') }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($listing->status === 'available')
                                    <flux:badge color="green">Available</flux:badge>
                                @elseif ($listing->status === 'sold_out')
                                    <flux:badge color="amber">Sold Out</flux:badge>
                                @else
                                    <flux:badge color="red">Expired</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-end space-x-2">
                                <flux:button href="{{ route('vendor.listings.edit', $listing->id) }}" size="sm" variant="subtle" wire:navigate>
                                    Edit
                                </flux:button>
                                
                                <flux:button
                                    type="button"
                                    size="sm"
                                    variant="danger"
                                    x-on:click="
                                        deleteId = {{ $listing->id }};
                                        deleteName = @js($listing->food_name ?? $listing->name);
                                        showDeleteModal = true;
                                    ">
                                    Delete
                                </flux:button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div
        x-show="showDeleteModal"
        x-cloak
        x-transition.opacity
        x-on:click.self="showDeleteModal = false"
        x-on:keydown.escape.window="showDeleteModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

        <div
            x-show="showDeleteModal"
            x-transition
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-zinc-800">

            <div class="mb-4 flex items-center gap-3">
                <div class="flex size-11 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <flux:icon name="exclamation-triangle" class="size-6" />
                </div>

                <flux:heading size="lg" class="text-red-600 dark:text-red-400">
                    Delete Food Listing
                </flux:heading>
            </div>

            <p class="mb-6 text-sm text-zinc-600 dark:text-zinc-300">
                Are you sure you want to remove
                <span
                    class="font-bold text-zinc-900 dark:text-zinc-100"
                    x-text="deleteName"
                ></span>?
                If reservations are attached to this food item, it will be safely archived and marked expired to preserve order records.
            </p>

            <div class="flex justify-end gap-3">

                <flux:button
                    type="button"
                    variant="subtle"
                    x-on:click="showDeleteModal = false"
                >
                    Cancel
                </flux:button>

                <flux:button
                    type="button"
                    variant="danger"
                    x-on:click="$wire.delete(deleteId); showDeleteModal = false"
                >
                    Confirm Delete
                </flux:button>

            </div>
        </div>
    </div>
</div>
