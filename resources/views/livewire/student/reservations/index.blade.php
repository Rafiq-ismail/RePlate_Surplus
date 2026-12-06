 <div
        class="student-reservations mx-auto flex w-full max-w-5xl flex-col gap-6 p-6"
        x-data="{
            showCancelModal: false,
            cancelReservationId: null,
            cancelReservationName: ''
        }">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">My <span class="student-reservation-title"> Reservations</flux:heading>
            <flux:text class="mt-2">Review your reservations or cancel before the pickup deadline.</flux:text>
        </div>
        <flux:button :href="route('student.reservations.create')" wire:navigate variant="primary">
            Reserve food
        </flux:button>
    </div>

    @if (session('status'))
        <flux:callout variant="success">{{ session('status') }}</flux:callout>
    @endif

    @error('reservation')
        <flux:callout variant="danger">{{ $message }}</flux:callout>
    @enderror

    @forelse ($this->reservations as $reservation)

        @php
            $pickupDeadline = $reservation->foodListing?->pickup_deadline;
            $isCollected = $reservation->pickup?->collected_at !== null;
            $isExpired = $pickupDeadline && $pickupDeadline->isPast();

            $canCancel = $reservation->status->value === 'reserved'
                && $pickupDeadline
                && $pickupDeadline->isFuture()
                && ! $isCollected;
        @endphp

        <section wire:key="reservation-{{ $reservation->id }}" class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <flux:heading size="lg">{{ $reservation->foodListing?->name ?? 'Food listing unavailable' }}</flux:heading>
                    <flux:text class="mt-1">
                        {{ $reservation->quantity }} item(s) · {{ $reservation->unit_price }} each · Total {{ $reservation->total_price }}
                    </flux:text>
                    <flux:text class="mt-1">
                        Pickup deadline:
                        {{ $reservation->foodListing?->pickup_deadline?->timezone('Asia/Kuala_Lumpur')->format('M j, Y g:i A') ?? 'Unavailable' }}
                    </flux:text>
                </div>

                <div class="flex items-center gap-3">
                    @if ($isCollected)
                        <flux:badge color="green">
                            Food Collected
                        </flux:badge>
                    @elseif ($isExpired && $reservation->status->value === 'reserved')
                        <flux:badge color="red">
                            Expired
                        </flux:badge>
                    @else
                        <flux:badge color="green">
                            {{ ucfirst($reservation->status->value) }}
                        </flux:badge>
                    @endif

                    @if ($canCancel)
                        <flux:button
                            type="button"
                            variant="danger"
                            x-on:click="
                                cancelReservationId = {{ $reservation->id }};
                                cancelReservationName = @js($reservation->foodListing?->name ?? 'Food listing unavailable');
                                showCancelModal = true;
                            ">
                            Cancel
                        </flux:button>
                    @endif
                </div>
            </div>

            @if ($reservation->status->value === 'reserved' && ! $canCancel)
                <div class="mt-3 text-sm text-neutral-500">
                    @if ($isCollected)
                        Food has already been collected. This reservation cannot be cancelled.
                    @elseif (! $pickupDeadline || $pickupDeadline->isPast())
                        The pickup deadline has passed. This reservation can no longer be cancelled.
                    @endif
                </div>
            @endif

            @if ($reservation->status->value === 'reserved' && $reservation->pickup)
                <div class="mt-5 border-t border-neutral-200 pt-4 dark:border-neutral-700">

                @if ($isCollected)

                    <div class="mt-2 text-sm text-neutral-500">
                        Collected on
                        {{ $reservation->pickup->collected_at->copy()->timezone('Asia/Kuala_Lumpur')->format('M j, Y g:i A') }}
                    </div>

                @elseif ($isExpired)

                    <p class="text-sm font-medium text-red-600 dark:text-red-400">
                        Your pickup deadline has passed. This reservation and verification code is no longer valid.
                    </p>

                    @else

                        <div class="student-verification-box rounded-lg p-4">
                            <flux:heading size="sm" class="!text-black">
                                Pickup Verification Code
                            </flux:heading>

                            <div class="my-3 text-center">
                                <p class="text-2xl font-bold tracking-widest text-green-800 dark:text-green-400">
                                    {{ $reservation->pickup->verification_code }}
                                </p>
                            </div>

                            <flux:text class="text-center text-sm !text-black">
                                Show this code to the vendor when collecting your food.
                            </flux:text>
                        </div>
                    @endif

                </div>
            @elseif ($reservation->status->value === 'reserved')
                <div class="mt-5 border-t border-neutral-200 pt-4 dark:border-neutral-700">
                    <flux:text class="text-sm text-neutral-500">
                        Your pickup verification code will appear here once the vendor generates it.
                    </flux:text>
                </div>
            @endif

        </section>
    @empty
        <div class="rounded-xl border border-dashed border-neutral-300 p-8 text-center dark:border-neutral-700">
            <flux:text>You have no reservations yet.</flux:text>
        </div>
    @endforelse

    <div
        x-show="showCancelModal"
        x-cloak
        x-transition.opacity
        x-on:click.self="showCancelModal = false"
        x-on:keydown.escape.window="showCancelModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div
            x-show="showCancelModal"
            x-transition
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-zinc-800"
        >
            <div class="mb-4 flex items-center gap-3">
                <div class="flex size-11 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <flux:icon name="exclamation-triangle" class="size-6" />
                </div>

                <flux:heading size="lg">
                    Cancel Reservation?
                </flux:heading>
            </div>

            <p class="mb-2 text-sm text-zinc-600 dark:text-zinc-300">
                Are you sure you want to cancel your reservation for
                <span
                    class="font-semibold text-zinc-900 dark:text-white"
                    x-text="cancelReservationName"
                ></span>?
            </p>

            <p class="mb-6 text-sm text-zinc-500 dark:text-zinc-400">
                Cancelling will release your reserved food so another student can reserve it.
            </p>

            <div class="flex justify-end gap-3">

                <flux:button
                    type="button"
                    variant="subtle"
                    x-on:click="showCancelModal = false"
                >
                    Keep Reservation
                </flux:button>

                <flux:button
                    type="button"
                    variant="danger"
                    x-on:click="$wire.cancel(cancelReservationId); showCancelModal = false"
                >
                    Yes, Cancel Reservation
                </flux:button>

            </div>
        </div>
    </div>
</div>