# Contributing

Thanks for helping improve laravel-route-policy.

## Development setup

```bash
composer install
composer test
composer analyse
composer format
```

## Guidelines

- Keep the 0.x scope focused on declarative resource-level authorization
- Do not add authentication, role management, or a permissions admin UI
- Prefer immutable value objects and named arguments over loosely typed arrays
- Add Pest tests for bug fixes and features
- Fail closed: resolver, handler, or configuration failures must never allow
- Do not convert infrastructure errors into ordinary deny decisions

## Pull requests

1. Create a focused branch
2. Cover the change with tests
3. Update docs when the public API changes
4. Keep the PR description concrete
