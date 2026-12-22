<?php

declare(strict_types=1);

namespace ErickLabs\LaravelRoutePolicy\Core\Models;

use ErickLabs\LaravelRoutePolicy\Exceptions\InvalidPrincipal;

final readonly class Principal
{
    /**
     * @param  list<string>  $roles
     * @param  list<string>  $scopes
     * @param  array<string, mixed>  $attributes
     */
    public function __construct(
        public string|int $id,
        public array $roles = [],
        public array $scopes = [],
        public string|int|null $tenantId = null,
        public array $attributes = [],
    ) {
        self::assertStringList($this->roles, 'roles');
        self::assertStringList($this->scopes, 'scopes');
    }

    /**
     * @param  array<mixed>  $values
     */
    private static function assertStringList(array $values, string $field): void
    {
        foreach ($values as $value) {
            if (! is_string($value) || $value === '') {
                throw new InvalidPrincipal(
                    "Principal {$field} must be a list of non-empty strings."
                );
            }
        }
    }
}
