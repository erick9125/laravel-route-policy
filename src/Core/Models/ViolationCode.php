<?php

declare(strict_types=1);

namespace ErickMorales\LaravelRoutePolicy\Core\Models;

enum ViolationCode: string
{
    case Unauthenticated = 'unauthenticated';
    case MissingRole = 'missing_role';
    case MissingScope = 'missing_scope';
    case TenantMismatch = 'tenant_mismatch';
    case OwnershipMismatch = 'ownership_mismatch';
    case ResourceNotFound = 'resource_not_found';
    case CustomPolicyDenied = 'custom_policy_denied';
}
