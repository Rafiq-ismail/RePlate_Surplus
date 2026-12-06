
<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows students to access student dashboard', function () {
    $user = User::factory()->create([
        'role' => 'student',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user)
        ->get('/student/dashboard')
        ->assertOk();
});

it('blocks students from vendor and admin dashboards', function () {
    $user = User::factory()->create([
        'role' => 'student',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user)
        ->get('/vendor/dashboard')
        ->assertForbidden();

    $this->actingAs($user)
        ->get('/admin/dashboard')
        ->assertForbidden();
});

it('allows vendors to access vendor dashboard', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $user->role = 'vendor';
    $user->save();

    $this->actingAs($user)
        ->get('/vendor/dashboard')
        ->assertOk();
});

it('allows admins to access admin dashboard', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $user->role = 'admin';
    $user->save();

    $this->actingAs($user)
        ->get('/admin/dashboard')
        ->assertOk();
});

it('redirects guests to login', function () {
    $this->get('/admin/dashboard')
        ->assertRedirect(route('login'));
});

it('blocks unverified users from protected dashboards', function () {
    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $this->actingAs($user)
        ->get('/student/dashboard')
        ->assertRedirect(route('verification.notice'));
});
