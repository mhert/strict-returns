<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Result\Err;
use StrictReturns\Result\Ok;
use StrictReturns\Tests\Integration\Fixtures\Math\Calculator;
use StrictReturns\Tests\Integration\Fixtures\Math\MathError;

#[CoversNothing]
final class CalculatorScenarioTest extends TestCase
{
    #[Test]
    public function divideReturnsOkForValidDivision(): void
    {
        $calculator = new Calculator();

        $result = $calculator->divide(10, 2);

        self::assertInstanceOf(Ok::class, $result);
        self::assertSame(5, $result->value());
    }

    #[Test]
    public function divideReturnsErrForZeroDivisor(): void
    {
        $calculator = new Calculator();

        $result = $calculator->divide(10, 0);

        self::assertInstanceOf(Err::class, $result);
        self::assertSame(MathError::DivisionByZero, $result->error());
    }

    #[Test]
    public function consumerBranchesOnResult(): void
    {
        $calculator = new Calculator();
        $describe = static function (int $a, int $b) use ($calculator): string {
            $result = $calculator->divide($a, $b);

            return match ($result::class) {
                Ok::class => "ok:{$result->value()}",
                Err::class => "err:{$result->error()->name}"
            };
        };

        self::assertSame('ok:5', $describe(10, 2));
        self::assertSame('err:DivisionByZero', $describe(10, 0));
    }

    #[Test]
    public function divideChainReturnsOkWhenAllDivisorsAreValid(): void
    {
        $calculator = new Calculator();

        $result = $calculator->divideChain(100, 5, 2);

        self::assertInstanceOf(Ok::class, $result);
        self::assertSame(10, $result->value());
    }

    #[Test]
    public function divideChainPropagatesErrorFromFirstDivision(): void
    {
        $calculator = new Calculator();

        $result = $calculator->divideChain(100, 0, 5);

        self::assertInstanceOf(Err::class, $result);
        self::assertSame(MathError::DivisionByZero, $result->error());
    }

    #[Test]
    public function divideChainPropagatesErrorFromSecondDivision(): void
    {
        $calculator = new Calculator();

        $result = $calculator->divideChain(100, 5, 0);

        self::assertInstanceOf(Err::class, $result);
        self::assertSame(MathError::DivisionByZero, $result->error());
    }
}
