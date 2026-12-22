<?php

declare(strict_types=1);

namespace ErickLabs\LaravelRoutePolicy\Core\Evaluation;

use ErickLabs\LaravelRoutePolicy\Core\Models\Principal;

final class ScopeEvaluator
{
    /**
     * @param  list<string>  $requiredScopes
     */
    public function passes(array $requiredScopes, Principal $principal): bool
    {
        foreach ($requiredScopes as $scope) {
            if (! in_array($scope, $principal->scopes, true)) {
                return false;
            }
        }

        return true;
    }
}
