<?php

use App\Livewire\Marketplace\Index as MarketplaceIndex;
use App\Livewire\Marketplace\Show as MarketplaceShow;
use App\Livewire\Student\Reservations\Create as CreateReservation;
use App\Livewire\Student\Reservations\Index as ReservationIndex;
use App\Livewire\Vendor\Listings\Create as CreateVendorListing;
use App\Livewire\Vendor\Listings\Edit as EditVendorListing;
use App\Livewire\Vendor\Listings\Index as VendorListingIndex;
use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Vendor\Pickups\Index as VendorPickupIndex;

Route::view('/', 'welcome')->name('home');

Route::get('/marketplace', MarketplaceIndex::class)->name('marketplace.index');
Route::get('/marketplace/{listing}', MarketplaceShow::class)->name('marketplace.show');
Route::get('/food-listings', MarketplaceIndex::class)->name('food-listings.index');
Route::get('/food-listings/{listing}', MarketplaceShow::class)->name('food-listings.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return 'Welcome to RePlate Student Dashboard';
        })->name('dashboard');

        Route::get('/reservations', ReservationIndex::class)->name('reservations.index');
        Route::get('/reservations/create', CreateReservation::class)->name('reservations.create');
    });

Route::middleware(['auth', 'verified', 'role:vendor'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return 'Welcome to RePlate Vendor Dashboard';
        })->name('dashboard');

        Route::get('/listings', VendorListingIndex::class)->name('listings.index');
        Route::get('/listings/create', CreateVendorListing::class)->name('listings.create');
        Route::get('/listings/{listing}/edit', EditVendorListing::class)->name('listings.edit');

        Route::get('/pickups', VendorPickupIndex::class)->name('pickups.index');
    });

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return 'Welcome to RePlate Admin Dashboard';
        })->name('dashboard');
    });

require __DIR__.'/settings.php';
