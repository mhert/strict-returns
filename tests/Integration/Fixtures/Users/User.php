<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration\Fixtures\Users;

final readonly class User
{
    public function __construct(
        public string $email,
        public string $name
    ) {
    }
}
