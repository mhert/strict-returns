<?php

declare(strict_types = 1);

namespace StrictReturns\Option;

/**
 * @template-covariant T
 * @inheritors Some|None
 */
abstract readonly class Option
{
    /**
     * @template TVal
     * @param TVal $value
     * @return Some<TVal>
     */
    public static function some(mixed $value): Some
    {
        return new Some($value);
    }

    /** @return None<never> */
    public static function none(): None
    {
        /** @var None<never> */
        return new None();
    }

    /**
     * @assert-if-true Some<T> $this
     * @assert-if-false None<T> $this
     */
    abstract public function isSome(): bool;

    /**
     * @assert-if-true None<T> $this
     * @assert-if-false Some<T> $this
     */
    abstract public function isNone(): bool;

    /**
     * @return T
     * @throws UnwrapException When called on a None.
     */
    abstract public function value(): mixed;
}
