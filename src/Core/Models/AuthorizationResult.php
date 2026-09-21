<?php

declare(strict_types=1);

namespace ErickMorales\LaravelRoutePolicy\Core\Models;

final readonly class AuthorizationResult
{
    /**
     * @param  list<ViolationCode>  $violations
     */
    public function __construct(
        public bool $allowed,
        public array $violations = [],
    ) {}

    public static function allow(): self
    {
        return new self(true);
    }

    public static function deny(ViolationCode $violation): self
    {
        return new self(false, [$violation]);
    }
}
