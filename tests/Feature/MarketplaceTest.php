<?php

use App\Livewire\Marketplace\Index;
use App\Livewire\Marketplace\Show;
use App\Models\FoodCategory;
use App\Models\FoodListing;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('anyone can view marketplace feed and search listings', function () {
    $category = FoodCategory::factory()->create(['name' => 'Pastries']);
    $vendor = Vendor::factory()->create(['business_name' => 'Bakehouse Stall']);

    $listing1 = FoodListing::factory()->create([
        'category_id' => $category->id,
        'vendor_id' => $vendor->id,
        'food_name' => 'Apple Crumble Danish',
        'status' => 'available',
        'quantity' => 5,
        'pickup_deadline' => now()->addHours(2),
    ]);

    $listing2 = FoodListing::factory()->create([
        'food_name' => 'Fried Noodles',
        'status' => 'available',
        'quantity' => 3,
        'pickup_deadline' => now()->addHours(2),
    ]);

    $this->get(route('marketplace.index'))
        ->assertOk()
        ->assertSee('Campus Food Rescue', false)
        ->assertSee('Apple Crumble Danish')
        ->assertSee('Fried Noodles');

    Livewire::test(Index::class)
        ->set('search', 'Apple')
        ->assertSee('Apple Crumble Danish')
        ->assertDontSee('Fried Noodles');
});

test('student can view listing detail and reserve portions', function () {
    $student = User::factory()->create(['role' => 'student']);
    $vendor = Vendor::factory()->create(['business_name' => 'Selera Cafe']);
    $listing = FoodListing::factory()->create([
        'vendor_id' => $vendor->id,
        'food_name' => 'Nasi Lemak Special',
        'discounted_price' => 3.00,
        'original_price' => 6.00,
        'quantity' => 5,
        'pickup_deadline' => now()->addHours(2),
        'status' => 'available',
    ]);

    $this->actingAs($student)
        ->get(route('marketplace.show', $listing->id))
        ->assertOk()
        ->assertSee('Nasi Lemak Special')
        ->assertSee('Selera Cafe')
        ->assertSee('Reserve your portion');

    Livewire::actingAs($student)
        ->test(Show::class, ['listing' => $listing])
        ->set('quantity', 2)
        ->call('reserve')
        ->assertRedirect(route('student.reservations.index'));

    $this->assertDatabaseHas('reservations', [
        'user_id' => $student->id,
        'food_listing_id' => $listing->id,
        'quantity' => 2,
        'total_price' => 6.00,
    ]);

    expect($listing->fresh()->quantity)->toBe(3);
});
