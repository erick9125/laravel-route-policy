<?php

declare(strict_types=1);

use ErickLabs\LaravelRoutePolicy\Core\Models\RoutePolicy;
use ErickLabs\LaravelRoutePolicy\Exceptions\InvalidPolicyConfiguration;

it('restores a policy exported with var_export like the route cache does', function (): void {
    $policy = new RoutePolicy(
        resource: 'invoice',
        action: 'approve',
        roles: ['admin', 'manager'],
        scopes: ['invoice:approve'],
        tenant: true,
        ownership: true,
        handlers: ['InvoiceCanApprovePolicy'],
    );

    $restored = eval('return '.var_export($policy, true).';');

    expect($restored)
        ->toBeInstanceOf(RoutePolicy::class)
        ->toEqual($policy);
});

it('validates a policy restored from exported state', function (): void {
    RoutePolicy::__set_state([
        'resource' => 'invoice',
        'action' => 'read',
        'roles' => [''],
        'scopes' => [],
        'tenant' => false,
        'ownership' => false,
        'handlers' => [],
    ]);
})->throws(InvalidPolicyConfiguration::class);

it('rejects an empty resource', function (): void {
    new RoutePolicy(resource: '');
})->throws(InvalidPolicyConfiguration::class);

it('rejects an empty action', function (): void {
    new RoutePolicy(action: '');
})->throws(InvalidPolicyConfiguration::class);

it('rejects a role with surrounding whitespace', function (): void {
    new RoutePolicy(roles: [' admin ']);
})->throws(InvalidPolicyConfiguration::class);

it('rejects a scope with surrounding whitespace', function (): void {
    new RoutePolicy(scopes: ['invoice:read ']);
})->throws(InvalidPolicyConfiguration::class);
