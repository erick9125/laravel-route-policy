<?php

declare(strict_types=1);

use ErickMorales\LaravelRoutePolicy\Core\Evaluation\ScopeEvaluator;
use ErickMorales\LaravelRoutePolicy\Core\Models\Principal;

function scopeEvaluator(): ScopeEvaluator
{
    return new ScopeEvaluator;
}

function principalWithScopes(string ...$scopes): Principal
{
    return new Principal(id: 1, scopes: array_values($scopes));
}

it('allows when no scopes are required', function (): void {
    expect(scopeEvaluator()->passes([], principalWithScopes()))->toBeTrue();
});

it('allows when the principal has every required scope', function (): void {
    expect(scopeEvaluator()->passes(
        ['invoice:read', 'invoice:export'],
        principalWithScopes('invoice:read', 'invoice:export', 'invoice:list'),
    ))->toBeTrue();
});

it('denies when a required scope is missing', function (): void {
    expect(scopeEvaluator()->passes(
        ['invoice:read', 'invoice:export'],
        principalWithScopes('invoice:read'),
    ))->toBeFalse();
});

it('denies when the principal has a related but different scope', function (): void {
    expect(scopeEvaluator()->passes(
        ['invoice:read'],
        principalWithScopes('invoice:list'),
    ))->toBeFalse();
});

it('compares scopes strictly', function (): void {
    expect(scopeEvaluator()->passes(
        ['invoice:read'],
        principalWithScopes('Invoice:read'),
    ))->toBeFalse();
});
