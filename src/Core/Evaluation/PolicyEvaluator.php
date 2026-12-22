<?php

declare(strict_types=1);

namespace ErickLabs\LaravelRoutePolicy\Core\Evaluation;

use ErickLabs\LaravelRoutePolicy\Core\Models\AuthorizationContext;
use ErickLabs\LaravelRoutePolicy\Core\Models\AuthorizationResult;
use ErickLabs\LaravelRoutePolicy\Core\Models\Principal;
use ErickLabs\LaravelRoutePolicy\Core\Models\RoutePolicy;
use ErickLabs\LaravelRoutePolicy\Core\Models\ViolationCode;
use ErickLabs\LaravelRoutePolicy\Exceptions\PolicyEvaluationException;

final class PolicyEvaluator
{
    public function __construct(
        private readonly RoleEvaluator $roleEvaluator = new RoleEvaluator,
        private readonly ScopeEvaluator $scopeEvaluator = new ScopeEvaluator,
    ) {}

    public function evaluate(RoutePolicy $policy, AuthorizationContext $context): AuthorizationResult
    {
        $this->assertClaimsOnly($policy);
        $this->assertMatchesContext($policy, $context);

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

    private function assertMatchesContext(RoutePolicy $policy, AuthorizationContext $context): void
    {
        if ($this->differs($policy->resource, $context->resourceType)
            || $this->differs($policy->action, $context->action)) {
            throw new PolicyEvaluationException(
                'The route policy resource or action does not match the authorization context.'
            );
        }
    }

    private function differs(?string $declared, ?string $actual): bool
    {
        return $declared !== null && $actual !== null && $declared !== $actual;
    }

    private function usablePrincipal(?Principal $principal): ?Principal
    {
        if ($principal === null) {
            return null;
        }

        if (is_string($principal->id) && trim($principal->id) === '') {
            return null;
        }

        return $principal;
    }
}
