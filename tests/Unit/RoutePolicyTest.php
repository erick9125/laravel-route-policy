<?php

declare(strict_types=1);

use ErickMorales\LaravelRoutePolicy\Core\Models\RoutePolicy;
use ErickMorales\LaravelRoutePolicy\Exceptions\InvalidPolicyConfiguration;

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
