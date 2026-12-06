
<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('regenerates the session after login', function () {
    $user = User::factory()->create([
        'password' => Hash::make('Password123!'),
    ]);

    $this->get('/login');

    $oldSessionId = session()->getId();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'Password123!',
    ]);

    $this->assertAuthenticatedAs($user);

    expect(session()->getId())
        ->not->toBe($oldSessionId);
});

it('logs out authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout');

    $this->assertGuest();
});

it('invalidates session data after logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession([
            'security_test' => 'replate-secret',
        ])
        ->post('/logout');

    $this->assertGuest();

    expect(session()->has('security_test'))
        ->toBeFalse();
});
