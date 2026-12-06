<?php

use App\Actions\FoodListings\CreateFoodListingAction;
use App\Actions\FoodListings\DeleteFoodListingAction;
use App\Actions\FoodListings\UpdateFoodListingAction;
use App\Models\FoodCategory;
use App\Models\FoodListing;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('vendor can create food listing via action', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    $vendor = Vendor::factory()->create(['user_id' => $user->id]);
    $category = FoodCategory::factory()->create();

    $action = new CreateFoodListingAction();

    $listing = $action->handle($user, [
        'category_id' => $category->id,
        'food_name' => 'Chicken Rice Box',
        'description' => 'Steamed chicken with fragrant rice',
        'original_price' => 10.00,
        'discounted_price' => 5.00,
        'quantity' => 10,
        'pickup_deadline' => now()->addHours(3)->toDateTimeString(),
        'status' => 'available',
    ]);

    expect($listing)->toBeInstanceOf(FoodListing::class)
        ->and($listing->food_name)->toBe('Chicken Rice Box')
        ->and((float) $listing->original_price)->toBe(10.00)
        ->and((float) $listing->discounted_price)->toBe(5.00)
        ->and($listing->discount_percentage)->toBe(50.0)
        ->and($listing->quantity)->toBe(10)
        ->and($listing->vendor_id)->toBe($vendor->id);
});

test('action throws exception when discounted price exceeds original price', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    Vendor::factory()->create(['user_id' => $user->id]);

    $action = new CreateFoodListingAction();

    $action->handle($user, [
        'food_name' => 'Invalid Pricing Item',
        'original_price' => 10.00,
        'discounted_price' => 15.00,
        'quantity' => 5,
        'pickup_deadline' => now()->addHours(2)->toDateTimeString(),
    ]);
})->throws(ValidationException::class);

test('student cannot create food listing via action', function () {
    $student = User::factory()->create(['role' => 'student']);
    $action = new CreateFoodListingAction();

    $action->handle($student, [
        'food_name' => 'Sneaky Meal',
        'original_price' => 10.00,
        'discounted_price' => 5.00,
        'quantity' => 5,
        'pickup_deadline' => now()->addHours(2)->toDateTimeString(),
    ]);
})->throws(AuthorizationException::class);

test('vendor can update their food listing via action', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    $vendor = Vendor::factory()->create(['user_id' => $user->id]);
    $listing = FoodListing::factory()->create(['vendor_id' => $vendor->id, 'quantity' => 5]);

    $action = new UpdateFoodListingAction();

    $updated = $action->handle($user, $listing, [
        'food_name' => 'Updated Chicken Rice',
        'original_price' => 12.00,
        'discounted_price' => 6.00,
        'quantity' => 8,
    ]);

    expect($updated->food_name)->toBe('Updated Chicken Rice')
        ->and($updated->quantity)->toBe(8)
        ->and((float) $updated->discounted_price)->toBe(6.00);
});

test('updating quantity to 0 automatically marks listing as sold_out', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    $vendor = Vendor::factory()->create(['user_id' => $user->id]);
    $listing = FoodListing::factory()->create(['vendor_id' => $vendor->id, 'quantity' => 5, 'status' => 'available']);

    $action = new UpdateFoodListingAction();

    $updated = $action->handle($user, $listing, [
        'quantity' => 0,
    ]);

    expect($updated->quantity)->toBe(0)
        ->and($updated->status)->toBe('sold_out');
});

test('action physically deletes listing if no reservations exist', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    $vendor = Vendor::factory()->create(['user_id' => $user->id]);
    $listing = FoodListing::factory()->create(['vendor_id' => $vendor->id]);

    $action = new DeleteFoodListingAction();

    $result = $action->handle($user, $listing);

    expect($result)->toBeTrue();
    $this->assertDatabaseMissing('food_listings', ['id' => $listing->id]);
});

test('action deactivates listing instead of breaking foreign keys when reservations exist', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    $vendor = Vendor::factory()->create(['user_id' => $user->id]);
    $student = User::factory()->create(['role' => 'student']);
    $listing = FoodListing::factory()->create(['vendor_id' => $vendor->id]);

    Reservation::query()->create([
        'user_id' => $student->id,
        'food_listing_id' => $listing->id,
        'quantity' => 2,
        'unit_price' => 5.00,
        'total_price' => 10.00,
        'status' => 'reserved',
    ]);

    $action = new DeleteFoodListingAction();

    $result = $action->handle($user, $listing);

    expect($result)->toBeTrue();
    $this->assertDatabaseHas('food_listings', [
        'id' => $listing->id,
        'status' => 'expired',
        'quantity' => 0,
    ]);
});
