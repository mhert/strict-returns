<?php

declare(strict_types = 1);

namespace StrictReturns\Result;

use Override;

/**
 * @template-covariant T
 * @template-covariant E
 * @extends Result<T, E>
 */
final readonly class Ok extends Result
{
    /** @param T $value */
    public function __construct(
        private mixed $value
    ) {
    }

    #[Override]
    public function isOk(): bool
    {
        return true;
    }

    #[Override]
    public function isErr(): bool
    {
        return false;
    }

    /** @return T */
    #[Override]
    public function value(): mixed
    {
        return $this->value;
    }

    /**
     * @return never
     * @throws UnwrapException
     */
    #[Override]
    public function error(): never
    {
        throw new UnwrapException('Called error() on an Ok value.');
    }
}
