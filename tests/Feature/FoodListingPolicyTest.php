
<?php

use App\Models\FoodListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

function createRoleUser(string $role): User
{
    $user = User::factory()->create();
    $user->role = $role;
    $user->save();

    return $user;
}

it('allows students to view food listings', function () {
    $student = createRoleUser('student');

    expect(Gate::forUser($student)->allows(
        'viewAny',
        FoodListing::class
    ))->toBeTrue();
});

it('prevents students from creating food listings', function () {
    $student = createRoleUser('student');

    expect(Gate::forUser($student)->allows(
        'create',
        FoodListing::class
    ))->toBeFalse();
});

it('allows vendors to create food listings', function () {
    $vendor = createRoleUser('vendor');

    expect(Gate::forUser($vendor)->allows(
        'create',
        FoodListing::class
    ))->toBeTrue();
});

it('prevents vendors from updating listings until ownership is implemented', function () {
    $vendor = createRoleUser('vendor');
    $listing = new FoodListing();

    expect(Gate::forUser($vendor)->allows(
        'update',
        $listing
    ))->toBeFalse();
});

it('allows admins to update food listings', function () {
    $admin = createRoleUser('admin');
    $listing = new FoodListing();

    expect(Gate::forUser($admin)->allows(
        'update',
        $listing
    ))->toBeTrue();
});

it('allows admins to delete food listings', function () {
    $admin = createRoleUser('admin');
    $listing = new FoodListing();

    expect(Gate::forUser($admin)->allows(
        'delete',
        $listing
    ))->toBeTrue();
});

it('prevents students from deleting food listings', function () {
    $student = createRoleUser('student');
    $listing = new FoodListing();

    expect(Gate::forUser($student)->allows(
        'delete',
        $listing
    ))->toBeFalse();
});

it('denies unknown roles from accessing food listings', function () {
    $unknownUser = createRoleUser('hacker');
    $listing = new FoodListing();

    expect(Gate::forUser($unknownUser)->allows(
        'viewAny',
        FoodListing::class
    ))->toBeFalse();

    expect(Gate::forUser($unknownUser)->allows(
        'create',
        FoodListing::class
    ))->toBeFalse();

    expect(Gate::forUser($unknownUser)->allows(
        'update',
        $listing
    ))->toBeFalse();

    expect(Gate::forUser($unknownUser)->allows(
        'delete',
        $listing
    ))->toBeFalse();
});