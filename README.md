# Laravel Route Policy

Declarative resource-level authorization for Laravel.

Laravel Route Policy helps applications enforce consistent access
control using roles, scopes, ownership, tenant boundaries, resource
context, and extensible policies while keeping authorization logic
out of controllers.

**Status:** `0.1.0` ships the framework-agnostic core only (principal,
roles, scopes). Laravel middleware, attributes, ownership, and tenant
isolation are on the roadmap; the API may change before `1.0`.

|         |                                                |
| ------- | ---------------------------------------------- |
| Package | `ericklabs/laravel-route-policy`               |
| Runtime | PHP 8.2+, Laravel 11+ (integration upcoming)   |
| License | MIT                                            |

A Spanish-language summary is available in [README.es.md](README.es.md); this file is the full reference.

---

## Installation

```bash
composer require ericklabs/laravel-route-policy
```

Requires PHP 8.2 or newer. The core has no runtime dependencies, so it works
in any PHP project as well as in Laravel. There is no service provider,
config file, or migration to publish yet: use the classes directly, as shown
in [Current core](#current-core).

While the package is `0.x`, minor releases may include breaking changes.
Composer's default `^0.1` constraint already keeps you on `0.1.x`.

---

## The problem

Laravel already has Policies and Gates, but real applications still scatter
authorization across controllers:

```php
if ($user->id !== $invoice->user_id) {
    abort(403);
}

if ($user->tenant_id !== $invoice->tenant_id) {
    abort(403);
}

if (! $user->hasRole('manager')) {
    abort(403);
}
```

That answers fragments of the real question:

> May **this** caller perform **this** action on **this** resource?

`GET /invoices/100` can succeed for an authenticated user who has
`invoice:read` even when invoice `100` belongs to another tenant or another
owner.

---

## Authentication vs authorization

This package does **not** authenticate users.

It answers:

> Can this principal perform this action on this resource?

It does **not** answer:

> Who is this user?

Authorization decisions depend on trusted principal and resource mappings.
Incorrect policy configuration can still produce authorization vulnerabilities.

---

## Current core

The first slice is framework-agnostic. It evaluates:

```
principal
  → roles (ANY)
  → scopes (ALL)
```

Resource lookup, tenant isolation, ownership, custom handlers, and Laravel
attributes are intentionally out of this slice. Declaring those requirements
fails closed with `PolicyEvaluationException` instead of allowing the request.

```php
use ErickLabs\LaravelRoutePolicy\Core\Evaluation\PolicyEvaluator;
use ErickLabs\LaravelRoutePolicy\Core\Models\AuthorizationContext;
use ErickLabs\LaravelRoutePolicy\Core\Models\Principal;
use ErickLabs\LaravelRoutePolicy\Core\Models\RoutePolicy;

$principal = new Principal(
    id: 1,
    roles: ['manager'],
    scopes: ['invoice:read'],
);

$result = (new PolicyEvaluator)->evaluate(
    new RoutePolicy(
        resource: 'invoice',
        action: 'read',
        roles: ['admin', 'manager'],
        scopes: ['invoice:read'],
    ),
    new AuthorizationContext(principal: $principal),
);

if (! $result->allowed) {
    // $result->violations contains ViolationCode values for internal use.
}
```

Roles use ANY semantics. Scopes use ALL semantics. Evaluation stops at the
first violation. A missing principal, or one with a blank id, is
`unauthenticated`, never an allow.

When both the policy and the context set `resource`/`resourceType` or
`action`, they must match; a mismatch throws `PolicyEvaluationException`.

`RoutePolicy` is a readonly value object that supports `var_export()`, so it
can be stored on routes (for example as a route default) and survives
`php artisan route:cache`.

---

## Intended Laravel API

Later releases compose middleware and PHP attributes:

```php
#[AuthorizeResource(
    resource: 'invoice',
    action: 'read',
    scopes: ['invoice:read'],
    tenant: true,
)]
public function show(Invoice $invoice)
{
    return $invoice;
}
```

The package will reuse Laravel route model binding. It will not query the
resource a second time.

---

## Failure behavior

- Missing principal, role, or scope → deny
- Invalid policy configuration (`InvalidPolicyConfiguration`) or invalid
  principal claims (`InvalidPrincipal`) → error, never allow
- Policy/context resource or action mismatch, or a requirement this release
  does not evaluate yet (tenant, ownership, handlers) →
  `PolicyEvaluationException`, never allow
- Infrastructure failures must remain errors (for example HTTP 500), not
  ordinary deny decisions
- Public HTTP responses must not leak tenant, owner, or principal details

---

## Testing

```bash
composer install
composer test
composer analyse
composer format
```

Unit tests cover the core evaluators without booting Laravel.

---

## Limitations and roadmap

Not in 0.1.0: JWT, authentication, OAuth, database role management, a
permissions panel, Casbin, OPA, Redis, persistent ACLs, GraphQL, WebSockets,
full audit logging, or Spatie Permission as a required dependency.

Upcoming slices: resource attributes, tenant and ownership evaluators, Laravel
middleware and attributes, custom policy handlers, controller/method
composition, and security integration tests.

---

## License

MIT
