<?php

declare(strict_types=1);

namespace ErickMorales\LaravelRoutePolicy\Core\Models;

final readonly class AuthorizationContext
{
    public function __construct(
        public ?Principal $principal,
        public mixed $resource = null,
        public ?string $resourceType = null,
        public ?string $action = null,
        public mixed $request = null,
    ) {}
}
