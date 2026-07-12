<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Unit\Result;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Result\Err;
use StrictReturns\Result\Ok;
use StrictReturns\Result\Result;

#[CoversClass(Result::class)]
final class ResultTest extends TestCase
{
    #[Test]
    public function okReturnsAnOkInstanceWrappingTheValue(): void
    {
        $result = Result::ok('payload');

        self::assertInstanceOf(Ok::class, $result);
        self::assertSame('payload', $result->value());
    }

    #[Test]
    public function okWithoutArgumentsWrapsNull(): void
    {
        $result = Result::ok();

        self::assertInstanceOf(Ok::class, $result);
        self::assertNull($result->value());
    }

    #[Test]
    public function errReturnsAnErrInstanceWrappingTheError(): void
    {
        $result = Result::err('boom');

        self::assertInstanceOf(Err::class, $result);
        self::assertSame('boom', $result->error());
    }

    #[Test]
    public function okReturnsANewInstancePerCall(): void
    {
        $first = Result::ok();
        $second = Result::ok();

        self::assertNotSame($first, $second);
    }

    #[Test]
    public function errReturnsANewInstancePerCall(): void
    {
        $first = Result::err('failure');
        $second = Result::err('failure');

        self::assertNotSame($first, $second);
    }
}
