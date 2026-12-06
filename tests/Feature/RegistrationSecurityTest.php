<?php

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('registers new users as students by default', function () {
    $user = app(CreateNewUser::class)->create([
        'name' => 'Test Student',
        'email' => 'student@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    expect($user->role)->toBe('student');
});

it('prevents users from assigning themselves admin role', function () {
    $user = app(CreateNewUser::class)->create([
        'name' => 'Fake Admin',
        'email' => 'admin@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
    ]);

    expect($user->role)->toBe('student');
});

it('prevents users from assigning themselves vendor role', function () {
    $user = app(CreateNewUser::class)->create([
        'name' => 'Fake Vendor',
        'email' => 'vendor@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'vendor',
    ]);

    expect($user->role)->toBe('student');
});

it('prevents role escalation through mass assignment', function () {
    $user = \App\Models\User::create([
        'name' => 'Security Test User',
        'email' => 'security-test@example.com',
        'password' => 'Password123!',
        'role' => 'admin',
    ]);

    $user->refresh();

    expect($user->role)->toBe('student');
    expect($user->isAdmin())->toBeFalse();
});
