<?php

declare(strict_types = 1);

namespace StrictReturns\Option;

use Override;

/**
 * @template-covariant T
 * @extends Option<T>
 */
final readonly class Some extends Option
{
    /** @param T $value */
    public function __construct(
        private mixed $value
    ) {
    }

    #[Override]
    public function isSome(): bool
    {
        return true;
    }

    #[Override]
    public function isNone(): bool
    {
        return false;
    }

    /** @return T */
    #[Override]
    public function value(): mixed
    {
        return $this->value;
    }
}
