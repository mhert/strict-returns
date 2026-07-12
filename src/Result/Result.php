<?php

declare(strict_types = 1);

namespace StrictReturns\Result;

/**
 * @template-covariant T
 * @template-covariant E
 * @inheritors Ok|Err
 */
abstract readonly class Result
{
    /**
     * @template TVal
     * @param TVal $value
     * @return Ok<TVal, never>
     */
    public static function ok(mixed $value = null): Ok
    {
        /** @var Ok<TVal, never> */
        return new Ok($value);
    }

    /**
     * @template EVal
     * @param EVal $error
     * @return Err<never, EVal>
     */
    public static function err(mixed $error): Err
    {
        /** @var Err<never, EVal> */
        return new Err($error);
    }

    /**
     * @assert-if-true Ok<T, E> $this
     * @assert-if-false Err<T, E> $this
     */
    abstract public function isOk(): bool;

    /**
     * @assert-if-true Err<T, E> $this
     * @assert-if-false Ok<T, E> $this
     */
    abstract public function isErr(): bool;

    /**
     * @return T
     * @throws UnwrapException When called on an Err.
     */
    abstract public function value(): mixed;

    /**
     * @return E
     * @throws UnwrapException When called on an Ok.
     */
    abstract public function error(): mixed;
}
