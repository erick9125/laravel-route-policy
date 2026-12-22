# Changelog

## Unreleased

### Added

- Core claims evaluation for an authenticated principal, roles (ANY), and scopes (ALL).
- Framework-agnostic models: `Principal`, `RoutePolicy`, `AuthorizationContext`, `AuthorizationResult`, and `ViolationCode`.

### Fixed

- `RoutePolicy` can be restored from `var_export()`, so routes that carry a policy work with `php artisan route:cache`.
