<?php

declare(strict_types = 1);

namespace StrictReturns\Result;

use Override;

/**
 * @template-covariant T
 * @template-covariant E
 * @extends Result<T, E>
 */
final readonly class Err extends Result
{
    /** @param E $error */
    public function __construct(
        private mixed $error
    ) {
    }

    #[Override]
    public function isOk(): bool
    {
        return false;
    }

    #[Override]
    public function isErr(): bool
    {
        return true;
    }

    /**
     * @return never
     * @throws UnwrapException
     */
    #[Override]
    public function value(): never
    {
        throw new UnwrapException('Called value() on an Err value.');
    }

    /** @return E */
    #[Override]
    public function error(): mixed
    {
        return $this->error;
    }
}
