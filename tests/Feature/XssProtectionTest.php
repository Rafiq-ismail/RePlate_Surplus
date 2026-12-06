
<?php

use Illuminate\Support\Facades\Blade;

it('escapes malicious script tags', function () {
    $input = '<script>alert("Hacked")</script>';

    $output = Blade::render(
        '{{ $foodName }}',
        ['foodName' => $input]
    );

    expect($output)
        ->not->toContain('<script>')
        ->toContain('&lt;script&gt;');
});

it('escapes malicious HTML attributes', function () {
    $input = '<img src=x onerror=alert(1)>';

    $output = Blade::render(
        '{{ $description }}',
        ['description' => $input]
    );

    expect($output)
        ->not->toContain('<img')
        ->toContain('&lt;img');
});

it('displays normal food names correctly', function () {
    $input = 'Nasi Lemak Ayam';

    $output = Blade::render(
        '{{ $foodName }}',
        ['foodName' => $input]
    );

    expect($output)->toBe('Nasi Lemak Ayam');
});
