<?php

declare(strict_types=1);

namespace ErickMorales\LaravelRoutePolicy\Core\Evaluation;

use ErickMorales\LaravelRoutePolicy\Core\Models\Principal;

final class RoleEvaluator
{
    /**
     * @param  list<string>  $requiredRoles
     */
    public function passes(array $requiredRoles, Principal $principal): bool
    {
        if ($requiredRoles === []) {
            return true;
        }

        foreach ($requiredRoles as $role) {
            if (in_array($role, $principal->roles, true)) {
                return true;
            }
        }

        return false;
    }
}
