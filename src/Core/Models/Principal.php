<?php

declare(strict_types=1);

namespace ErickMorales\LaravelRoutePolicy\Core\Models;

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
    ) {}
}
