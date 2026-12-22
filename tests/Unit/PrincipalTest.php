<?php

declare(strict_types=1);

use ErickLabs\LaravelRoutePolicy\Core\Models\Principal;
use ErickLabs\LaravelRoutePolicy\Exceptions\InvalidPrincipal;

it('accepts string roles and scopes', function (): void {
    $principal = new Principal(id: 1, roles: ['admin'], scopes: ['invoice:read']);

    expect($principal->roles)->toBe(['admin'])
        ->and($principal->scopes)->toBe(['invoice:read']);
});

it('rejects a non-string role', function (): void {
    new Principal(id: 1, roles: [1]);
})->throws(InvalidPrincipal::class);

it('rejects an empty scope', function (): void {
    new Principal(id: 1, scopes: ['']);
})->throws(InvalidPrincipal::class);
