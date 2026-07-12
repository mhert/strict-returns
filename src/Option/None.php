<?php

declare(strict_types = 1);

namespace StrictReturns\Option;

use Override;

/**
 * @template-covariant T
 * @extends Option<T>
 */
final readonly class None extends Option
{
    #[Override]
    public function isSome(): bool
    {
        return false;
    }

    #[Override]
    public function isNone(): bool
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
        throw new UnwrapException('Called value() on a None value.');
    }
}
