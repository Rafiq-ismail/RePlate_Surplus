<?php

use App\Livewire\Vendor\Listings\Create;
use App\Livewire\Vendor\Listings\Index;
use App\Models\FoodCategory;
use App\Models\FoodListing;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('vendor can visit vendor listings index page', function () {
    $vendorUser = User::factory()->create(['role' => 'vendor']);
    Vendor::factory()->create(['user_id' => $vendorUser->id]);

    $this->actingAs($vendorUser)
        ->get(route('vendor.listings.index'))
        ->assertOk()
        ->assertSee('Vendor Surplus Food Listings');
});

test('student is forbidden from accessing vendor listings', function () {
    $student = User::factory()->create(['role' => 'student']);

    $this->actingAs($student)
        ->get(route('vendor.listings.index'))
        ->assertForbidden();

    $this->actingAs($student)
        ->get(route('vendor.listings.create'))
        ->assertForbidden();
});

test('vendor can create surplus food listing via livewire', function () {
    $vendorUser = User::factory()->create(['role' => 'vendor']);
    $vendor = Vendor::factory()->create(['user_id' => $vendorUser->id]);
    $category = FoodCategory::factory()->create(['name' => 'Hot Meals']);

    Livewire::actingAs($vendorUser)
        ->test(Create::class)
        ->set('food_name', 'Mee Goreng Mamak')
        ->set('category_id', (string) $category->id)
        ->set('description', 'Fresh fried noodles')
        ->set('original_price', '6.00')
        ->set('discounted_price', '3.00')
        ->set('quantity', 5)
        ->set('pickup_deadline', now()->addHours(3)->format('Y-m-d\TH:i'))
        ->set('status', 'available')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('vendor.listings.index'));

    $this->assertDatabaseHas('food_listings', [
        'food_name' => 'Mee Goreng Mamak',
        'vendor_id' => $vendor->id,
        'quantity' => 5,
    ]);
});

test('validation fails when discounted price is higher than original price', function () {
    $vendorUser = User::factory()->create(['role' => 'vendor']);
    Vendor::factory()->create(['user_id' => $vendorUser->id]);
    $category = FoodCategory::factory()->create();

    Livewire::actingAs($vendorUser)
        ->test(Create::class)
        ->set('food_name', 'Invalid Price Nasi')
        ->set('category_id', (string) $category->id)
        ->set('original_price', '5.00')
        ->set('discounted_price', '8.00')
        ->set('quantity', 5)
        ->call('submit')
        ->assertHasErrors(['discounted_price']);
});
