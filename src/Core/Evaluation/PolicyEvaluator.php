<?php

declare(strict_types=1);

namespace ErickMorales\LaravelRoutePolicy\Core\Evaluation;

use ErickMorales\LaravelRoutePolicy\Core\Models\AuthorizationContext;
use ErickMorales\LaravelRoutePolicy\Core\Models\AuthorizationResult;
use ErickMorales\LaravelRoutePolicy\Core\Models\Principal;
use ErickMorales\LaravelRoutePolicy\Core\Models\RoutePolicy;
use ErickMorales\LaravelRoutePolicy\Core\Models\ViolationCode;
use ErickMorales\LaravelRoutePolicy\Exceptions\PolicyEvaluationException;

final class PolicyEvaluator
{
    public function __construct(
        private readonly RoleEvaluator $roleEvaluator = new RoleEvaluator,
        private readonly ScopeEvaluator $scopeEvaluator = new ScopeEvaluator,
    ) {}

    public function evaluate(RoutePolicy $policy, AuthorizationContext $context): AuthorizationResult
    {
        $this->assertClaimsOnly($policy);

        $principal = $this->usablePrincipal($context->principal);

        if ($principal === null) {
            return AuthorizationResult::deny(ViolationCode::Unauthenticated);
        }

        if (! $this->roleEvaluator->passes($policy->roles, $principal)) {
            return AuthorizationResult::deny(ViolationCode::MissingRole);
        }

        if (! $this->scopeEvaluator->passes($policy->scopes, $principal)) {
            return AuthorizationResult::deny(ViolationCode::MissingScope);
        }

        return AuthorizationResult::allow();
    }

    private function assertClaimsOnly(RoutePolicy $policy): void
    {
        if ($policy->tenant || $policy->ownership || $policy->handlers !== []) {
            throw new PolicyEvaluationException(
                'Tenant, ownership, and custom handlers are not evaluated by the core claims evaluator.'
            );
        }
    }

    private function usablePrincipal(?Principal $principal): ?Principal
    {
        if ($principal === null) {
            return null;
        }

        if (is_string($principal->id) && $principal->id === '') {
            return null;
        }

        return $principal;
    }
}
