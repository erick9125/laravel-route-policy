# Changelog

## 0.1.0 - 2026-12-22

### Added

- Core claims evaluation for an authenticated principal, roles (ANY), and scopes (ALL).
- Framework-agnostic models: `Principal`, `RoutePolicy`, `AuthorizationContext`, `AuthorizationResult`, and `ViolationCode`.
- Fail-closed `PolicyEvaluationException` when a policy declares tenant, ownership, or custom handlers, or when its `resource`/`action` does not match the authorization context.
- Validation: `RoutePolicy` rejects empty `resource`/`action` and roles, scopes, or handlers that are empty or have surrounding whitespace; `Principal` rejects non-string or empty roles and scopes (`InvalidPrincipal`). A blank or whitespace-only principal id is treated as unauthenticated.
- `RoutePolicy::__set_state()`, so routes that carry a policy keep working with `php artisan route:cache`.
