<?php

use App\Enums\ReservationStatus;
use App\Livewire\Student\Reservations\Create;
use App\Livewire\Student\Reservations\Index;
use App\Models\FoodListing;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

beforeEach(function () {
    if (! Schema::hasTable('food_listings')) {
        Schema::create('food_listings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->unsignedInteger('quantity_available');
            $table->timestamp('pickup_deadline');
            $table->timestamps();
        });
    }
});

function makeReservationListing(array $overrides = []): FoodListing
{
    $id = DB::table('food_listings')->insertGetId(array_merge([
        'name' => 'Vegetable box',
        'price' => 12.50,
        'discount_percentage' => 20,
        'quantity_available' => 5,
        'pickup_deadline' => now()->addDay(),
        'created_at' => now(),
        'updated_at' => now(),
    ], $overrides));

    return FoodListing::query()->findOrFail($id);
}

function makeReservationStudent(): User
{
    return User::factory()->create([
        'role' => 'student',
        'email_verified_at' => now(),
    ]);
}

it('creates a reservation at the discounted price and reduces listing stock', function () {
    $student = makeReservationStudent();
    $listing = makeReservationListing();

    Livewire::actingAs($student)
        ->test(Create::class)
        ->set('food_listing_id', (string) $listing->id)
        ->set('quantity', 2)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('student.reservations.index'));

    $reservation = Reservation::query()->sole();

    expect($reservation->user_id)->toBe($student->id)
        ->and($reservation->food_listing_id)->toBe($listing->id)
        ->and($reservation->quantity)->toBe(2)
        ->and($reservation->unit_price)->toBe('10.00')
        ->and($reservation->total_price)->toBe('20.00')
        ->and($reservation->status)->toBe(ReservationStatus::Reserved)
        ->and($listing->fresh()->quantity_available)->toBe(3);
});

it('rejects a reservation when stock is insufficient', function () {
    $student = makeReservationStudent();
    $listing = makeReservationListing(['quantity_available' => 1]);

    Livewire::actingAs($student)
        ->test(Create::class)
        ->set('food_listing_id', (string) $listing->id)
        ->set('quantity', 2)
        ->call('submit')
        ->assertHasErrors(['quantity']);

    expect(Reservation::query()->count())->toBe(0)
        ->and($listing->fresh()->quantity_available)->toBe(1);
});

it('rejects expired listings', function () {
    $student = makeReservationStudent();
    $listing = makeReservationListing([
        'pickup_deadline' => now()->subMinute(),
    ]);

    Livewire::actingAs($student)
        ->test(Create::class)
        ->set('food_listing_id', (string) $listing->id)
        ->set('quantity', 1)
        ->call('submit')
        ->assertHasErrors(['food_listing_id']);

    expect(Reservation::query()->count())->toBe(0)
        ->and($listing->fresh()->quantity_available)->toBe(5);
});

it('rejects zero and non-integer quantities', function () {
    $student = makeReservationStudent();
    $listing = makeReservationListing();

    Livewire::actingAs($student)
        ->test(Create::class)
        ->set('food_listing_id', (string) $listing->id)
        ->set('quantity', 0)
        ->call('submit')
        ->assertHasErrors(['quantity' => 'min']);

    expect(Reservation::query()->count())->toBe(0)
        ->and($listing->fresh()->quantity_available)->toBe(5);
});

it('cancels a reservation before the pickup deadline and restores stock', function () {
    $student = makeReservationStudent();
    $listing = makeReservationListing(['quantity_available' => 3]);
    $listing->decrement('quantity_available', 2);
    $reservation = Reservation::query()->create([
        'user_id' => $student->id,
        'food_listing_id' => $listing->id,
        'quantity' => 2,
        'unit_price' => 10,
        'total_price' => 20,
        'status' => ReservationStatus::Reserved,
    ]);

    Livewire::actingAs($student)
        ->test(Index::class)
        ->call('cancel', $reservation->id)
        ->assertHasNoErrors();

    expect($reservation->fresh()->status)->toBe(ReservationStatus::Cancelled)
        ->and($reservation->fresh()->cancelled_at)->not->toBeNull()
        ->and($listing->fresh()->quantity_available)->toBe(3);
});

it('does not cancel a reservation after its pickup deadline', function () {
    $student = makeReservationStudent();
    $listing = makeReservationListing([
        'quantity_available' => 3,
        'pickup_deadline' => now()->subMinute(),
    ]);
    $reservation = Reservation::query()->create([
        'user_id' => $student->id,
        'food_listing_id' => $listing->id,
        'quantity' => 2,
        'unit_price' => 10,
        'total_price' => 20,
        'status' => ReservationStatus::Reserved,
    ]);

    Livewire::actingAs($student)
        ->test(Index::class)
        ->call('cancel', $reservation->id)
        ->assertHasErrors(['reservation']);

    expect($reservation->fresh()->status)->toBe(ReservationStatus::Reserved)
        ->and($listing->fresh()->quantity_available)->toBe(3);
});

it('prevents students from cancelling another students reservation', function () {
    $owner = makeReservationStudent();
    $otherStudent = makeReservationStudent();
    $listing = makeReservationListing();
    $reservation = Reservation::query()->create([
        'user_id' => $owner->id,
        'food_listing_id' => $listing->id,
        'quantity' => 1,
        'unit_price' => 10,
        'total_price' => 10,
        'status' => ReservationStatus::Reserved,
    ]);

    Livewire::actingAs($otherStudent)
        ->test(Index::class)
        ->call('cancel', $reservation->id)
        ->assertStatus(404);

    expect($reservation->fresh()->status)->toBe(ReservationStatus::Reserved);
});
