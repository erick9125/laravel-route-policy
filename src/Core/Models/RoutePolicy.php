<?php

declare(strict_types=1);

namespace ErickLabs\LaravelRoutePolicy\Core\Models;

use ErickLabs\LaravelRoutePolicy\Exceptions\InvalidPolicyConfiguration;

final readonly class RoutePolicy
{
    /**
     * @param  list<string>  $roles
     * @param  list<string>  $scopes
     * @param  list<class-string|string>  $handlers
     */
    public function __construct(
        public ?string $resource = null,
        public ?string $action = null,
        public array $roles = [],
        public array $scopes = [],
        public bool $tenant = false,
        public bool $ownership = false,
        public array $handlers = [],
    ) {
        self::assertOptionalString($this->resource, 'resource');
        self::assertOptionalString($this->action, 'action');
        self::assertStringList($this->roles, 'roles');
        self::assertStringList($this->scopes, 'scopes');
        self::assertStringList($this->handlers, 'handlers');
    }

    /**
     * Rebuilds a policy exported with var_export(), e.g. by `php artisan route:cache`.
     * Goes through the constructor so cached values are validated again.
     *
     * @param  array<string, mixed>  $properties
     */
    public static function __set_state(array $properties): self
    {
        return new self(...$properties);
    }

    private static function assertOptionalString(?string $value, string $field): void
    {
        if ($value !== null && ! self::isTrimmedNonEmpty($value)) {
            throw new InvalidPolicyConfiguration(
                "Route policy {$field} must be null or a non-empty string without surrounding whitespace."
            );
        }
    }

    /**
     * @param  array<mixed>  $values
     */
    private static function assertStringList(array $values, string $field): void
    {
        foreach ($values as $value) {
            if (! is_string($value) || ! self::isTrimmedNonEmpty($value)) {
                throw new InvalidPolicyConfiguration(
                    "Route policy {$field} must be a list of non-empty strings without surrounding whitespace."
                );
            }
        }
    }

    private static function isTrimmedNonEmpty(string $value): bool
    {
        return $value !== '' && trim($value) === $value;
    }
}
