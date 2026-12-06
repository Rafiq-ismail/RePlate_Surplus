<?php

use App\Models\FoodListing;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

test('vendor can update their own listing but not another vendor listing', function () {
    $vendorUser1 = User::factory()->create(['role' => 'vendor']);
    $vendor1 = Vendor::factory()->create(['user_id' => $vendorUser1->id]);

    $vendorUser2 = User::factory()->create(['role' => 'vendor']);
    $vendor2 = Vendor::factory()->create(['user_id' => $vendorUser2->id]);

    $listing = FoodListing::factory()->create(['vendor_id' => $vendor1->id]);

    // Owning vendor CAN update & delete
    expect(Gate::forUser($vendorUser1)->allows('update', $listing))->toBeTrue()
        ->and(Gate::forUser($vendorUser1)->allows('delete', $listing))->toBeTrue();

    // Another vendor CANNOT update or delete
    expect(Gate::forUser($vendorUser2)->allows('update', $listing))->toBeFalse()
        ->and(Gate::forUser($vendorUser2)->allows('delete', $listing))->toBeFalse();
});

test('admin can update and delete any listing', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $vendor = Vendor::factory()->create();
    $listing = FoodListing::factory()->create(['vendor_id' => $vendor->id]);

    expect(Gate::forUser($admin)->allows('update', $listing))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('delete', $listing))->toBeTrue();
});

test('student cannot create update or delete any listing', function () {
    $student = User::factory()->create(['role' => 'student']);
    $listing = FoodListing::factory()->create();

    expect(Gate::forUser($student)->allows('create', FoodListing::class))->toBeFalse()
        ->and(Gate::forUser($student)->allows('update', $listing))->toBeFalse()
        ->and(Gate::forUser($student)->allows('delete', $listing))->toBeFalse();
});
