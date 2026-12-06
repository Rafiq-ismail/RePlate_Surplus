<?php

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

beforeEach(function () {

    $this->app->instance('env', 'local');

    Route::middleware('web')->post(
        '/csrf-security-check',
        fn () => response('Request accepted', 200)
    );
});

it('rejects POST requests without a CSRF token', function () {
    $this->post('/csrf-security-check')
        ->assertStatus(419);
});

it('accepts POST requests with a valid CSRF token', function () {
    $token = 'replate-test-csrf-token';

    $this->withSession(['_token' => $token])
        ->post('/csrf-security-check', [
            '_token' => $token,
        ])
        ->assertOk();
});
