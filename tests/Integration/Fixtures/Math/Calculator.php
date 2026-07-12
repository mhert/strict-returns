<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration\Fixtures\Math;

use StrictReturns\Result\Err;
use StrictReturns\Result\Ok;
use StrictReturns\Result\Result;

use function intdiv;

final readonly class Calculator
{
    /**
     * @return Result<int, MathError>
     */
    public function divide(int $dividend, int $divisor): Result
    {
        if ($divisor === 0) {
            return Result::err(MathError::DivisionByZero);
        }

        return Result::ok(intdiv($dividend, $divisor));
    }

    /**
     * Divides $a by $b, then that quotient by $c, propagating the first failure.
     *
     * @return Result<int, MathError>
     */
    public function divideChain(int $a, int $b, int $c): Result
    {
        $first = $this->divide($a, $b);

        return match ($first::class) {
            Err::class => $first,
            Ok::class => $this->divide($first->value(), $c)
        };
    }
}
