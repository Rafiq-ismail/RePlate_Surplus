<div
    class="flex flex-col gap-6"
    x-data="{
        showCollectModal: false,
        collectPickupId: null
    }"
>
    <div>
        <flux:heading size="xl" level="1">Pickup <span class="student-reservation-title"> Management</flux:heading>
        <flux:subheading>
            Manage food reservations, generate verification codes, and verify customer collections.
        </flux:subheading>
    </div>

    @if (session('status'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-900/30 dark:text-green-400">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-900/30 dark:text-red-400">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto border rounded-xl border-zinc-200 dark:border-zinc-700">
        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
            <thead class="vendor-listing-header">
                <tr>
                    <th class="px-6 py-3 text-start font-semibold text-white">Customer</th>
                    <th class="px-6 py-3 text-start font-semibold text-white">Food Item</th>
                    <th class="px-6 py-3 text-start font-semibold text-white">Quantity</th>
                    <th class="px-6 py-3 text-start font-semibold text-white">Reservation</th>
                    <th class="px-6 py-3 text-start font-semibold text-white">Pickup</th>
                    <th class="px-6 py-3 text-start font-semibold text-white">Actions</th>
                </tr>
            </thead>

            <tbody class="vendor-listing-body divide-y divide-zinc-200">
                @forelse ($reservations as $reservation)
                    <tr>
                        <td class="px-6 py-4 text-zinc-700 dark:text-zinc-300">
                            {{ $reservation->user?->name ?? 'Unknown Customer' }}
                        </td>

                        <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                            {{ $reservation->foodListing?->food_name ?? 'Unknown Food' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $reservation->quantity }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($reservation->status === \App\Enums\ReservationStatus::Reserved)
                                <flux:badge color="green">Reserved</flux:badge>
                            @else
                                <flux:badge color="red">Cancelled</flux:badge>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if ($reservation->status === \App\Enums\ReservationStatus::Cancelled)
                                <flux:badge color="zinc">Not Available</flux:badge>
                            @else
                                @if ($reservation->pickup?->collected_at)
                                    <flux:badge color="green">Collected</flux:badge>
                                    <div class="mt-1 text-xs text-zinc-500">
                                        {{ $reservation->pickup->collected_at->copy()->timezone('Asia/Kuala_Lumpur')->format('M j, Y g:i A') }}
                                    </div>
                                @elseif ($reservation->pickup)
                                    <flux:badge color="amber">Awaiting Collection</flux:badge>
                                @else
                                    <flux:badge color="zinc">Not Generated</flux:badge>
                                @endif
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if ($reservation->status === \App\Enums\ReservationStatus::Reserved)

                                @if (!$reservation->pickup)
                                    <flux:button
                                        size="sm"
                                        variant="primary"
                                        class="vendor-primary-btn"
                                        wire:click="generateCode({{ $reservation->id }})"
                                        wire:loading.attr="disabled"
                                    >
                                        Generate Code
                                    </flux:button>

                                @elseif (!$reservation->pickup->collected_at)
                                    <div class="flex flex-col gap-2 min-w-48">
                                        <flux:input
                                            wire:model="verificationCodes.{{ $reservation->pickup->id }}"
                                            placeholder="Enter verification code"
                                        />

                                        @error('verificationCodes.' . $reservation->pickup->id)
                                            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-400">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <flux:button
                                            size="sm"
                                            variant="primary"
                                            class="vendor-primary-btn"
                                            x-on:click="
                                                collectPickupId = {{ $reservation->pickup->id }};
                                                showCollectModal = true;
                                            "
                                        >
                                            Verify Collection
                                        </flux:button>
                                    </div>
                                @else
                                    <span class="text-xs text-green-600 font-medium">
                                        Collection Completed
                                    </span>
                                @endif

                            @else
                                <span class="text-xs text-zinc-400">
                                    Not Available
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <flux:icon name="inbox" class="size-10 text-zinc-400 mx-auto mb-3" />
                            <flux:heading size="lg">No Reservations Found</flux:heading>
                            <flux:subheading>
                                Customer reservations will appear here.
                            </flux:subheading>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div
        x-show="showCollectModal"
        x-cloak
        x-transition.opacity
        x-on:click.self="showCollectModal = false"
        x-on:keydown.escape.window="showCollectModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            x-show="showCollectModal"
            x-transition
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-zinc-800"
        >
            <div class="mb-4 flex items-center gap-3">
                <div class="flex size-11 items-center justify-center rounded-full bg-green-100 text-green-700">
                    <flux:icon name="check-circle" class="size-6" />
                </div>

                <flux:heading size="lg">
                    Confirm Food Collection
                </flux:heading>
            </div>

            <p class="mb-2 text-sm text-zinc-600 dark:text-zinc-300">
                Are you sure you want to verify this food collection?
            </p>

            <p class="mb-6 text-sm text-zinc-500 dark:text-zinc-400">
                Make sure the student's verification code is correct before confirming. Once verified, the collection will be recorded as completed.
            </p>

            <div class="flex justify-end gap-3">

                <flux:button
                    type="button"
                    variant="subtle"
                    x-on:click="showCollectModal = false"
                >
                    Cancel
                </flux:button>

                <flux:button
                    type="button"
                    variant="primary"
                    class="vendor-primary-btn"
                    x-on:click="$wire.collect(collectPickupId); showCollectModal = false"
                >
                    Confirm Collection
                </flux:button>

            </div>
        </div>
    </div>
</div>
