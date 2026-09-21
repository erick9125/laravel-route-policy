<?php

declare(strict_types=1);

use ErickMorales\LaravelRoutePolicy\Core\Evaluation\PolicyEvaluator;
use ErickMorales\LaravelRoutePolicy\Core\Models\AuthorizationContext;
use ErickMorales\LaravelRoutePolicy\Core\Models\AuthorizationResult;
use ErickMorales\LaravelRoutePolicy\Core\Models\Principal;
use ErickMorales\LaravelRoutePolicy\Core\Models\RoutePolicy;
use ErickMorales\LaravelRoutePolicy\Core\Models\ViolationCode;
use ErickMorales\LaravelRoutePolicy\Exceptions\InvalidPolicyConfiguration;
use ErickMorales\LaravelRoutePolicy\Exceptions\PolicyEvaluationException;

function evaluator(): PolicyEvaluator
{
    return new PolicyEvaluator;
}

function authorizationContext(?Principal $principal = null): AuthorizationContext
{
    return new AuthorizationContext(
        principal: $principal ?? new Principal(
            id: 1,
            roles: ['manager'],
            scopes: ['invoice:read', 'invoice:approve'],
            tenantId: 'tenant-a',
        ),
    );
}

it('denies an unauthenticated principal', function (): void {
    $result = evaluator()->evaluate(
        new RoutePolicy(roles: ['admin']),
        new AuthorizationContext(principal: null),
    );

    expect($result)
        ->toBeInstanceOf(AuthorizationResult::class)
        ->allowed->toBeFalse()
        ->violations->toBe([ViolationCode::Unauthenticated]);
});

it('denies a principal without an id', function (): void {
    $result = evaluator()->evaluate(
        new RoutePolicy,
        authorizationContext(new Principal(id: '')),
    );

    expect($result->violations)->toBe([ViolationCode::Unauthenticated]);
});

it('allows a principal that matches any required role and every required scope', function (): void {
    $result = evaluator()->evaluate(
        new RoutePolicy(
            roles: ['admin', 'manager'],
            scopes: ['invoice:read'],
        ),
        authorizationContext(),
    );

    expect($result->allowed)->toBeTrue()
        ->and($result->violations)->toBeEmpty();
});

it('allows when no roles or scopes are required', function (): void {
    $result = evaluator()->evaluate(new RoutePolicy, authorizationContext());

    expect($result->allowed)->toBeTrue();
});

it('denies a missing role before checking scopes', function (): void {
    $result = evaluator()->evaluate(
        new RoutePolicy(
            roles: ['admin'],
            scopes: ['invoice:export'],
        ),
        authorizationContext(),
    );

    expect($result->allowed)->toBeFalse()
        ->and($result->violations)->toBe([ViolationCode::MissingRole]);
});

it('denies when a required scope is missing', function (): void {
    $result = evaluator()->evaluate(
        new RoutePolicy(scopes: ['invoice:read', 'invoice:export']),
        authorizationContext(),
    );

    expect($result->allowed)->toBeFalse()
        ->and($result->violations)->toBe([ViolationCode::MissingScope]);
});

it('allows an integer principal identifier', function (): void {
    $result = evaluator()->evaluate(
        new RoutePolicy,
        new AuthorizationContext(principal: new Principal(id: 0)),
    );

    expect($result->allowed)->toBeTrue();
});

it('fails closed when tenant isolation is declared', function (): void {
    evaluator()->evaluate(
        new RoutePolicy(tenant: true),
        authorizationContext(),
    );
})->throws(PolicyEvaluationException::class);

it('fails closed when ownership is declared', function (): void {
    evaluator()->evaluate(
        new RoutePolicy(ownership: true),
        authorizationContext(),
    );
})->throws(PolicyEvaluationException::class);

it('fails closed when custom handlers are declared', function (): void {
    evaluator()->evaluate(
        new RoutePolicy(handlers: ['InvoiceCanApprovePolicy']),
        authorizationContext(),
    );
})->throws(PolicyEvaluationException::class);

it('rejects a policy with a blank required role', function (): void {
    new RoutePolicy(roles: ['']);
})->throws(InvalidPolicyConfiguration::class);

it('rejects a policy with a non-string required scope', function (): void {
    new RoutePolicy(scopes: [1]);
})->throws(InvalidPolicyConfiguration::class);
