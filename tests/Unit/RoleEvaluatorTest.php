<?php

declare(strict_types=1);

use ErickMorales\LaravelRoutePolicy\Core\Evaluation\RoleEvaluator;
use ErickMorales\LaravelRoutePolicy\Core\Models\Principal;

function roleEvaluator(): RoleEvaluator
{
    return new RoleEvaluator;
}

function principalWithRoles(string ...$roles): Principal
{
    return new Principal(id: 1, roles: array_values($roles));
}

it('allows when no roles are required', function (): void {
    expect(roleEvaluator()->passes([], principalWithRoles()))->toBeTrue();
});

it('allows when the principal has the required role', function (): void {
    expect(roleEvaluator()->passes(['admin'], principalWithRoles('admin')))->toBeTrue();
});

it('allows when the principal has any of the required roles', function (): void {
    expect(roleEvaluator()->passes(['admin', 'manager'], principalWithRoles('manager')))->toBeTrue();
});

it('denies when the principal is missing the required role', function (): void {
    expect(roleEvaluator()->passes(['admin'], principalWithRoles('user')))->toBeFalse();
});

it('compares roles strictly', function (): void {
    expect(roleEvaluator()->passes(['1'], principalWithRoles('01')))->toBeFalse();
});
