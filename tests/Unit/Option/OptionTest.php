<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Unit\Option;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Option\None;
use StrictReturns\Option\Option;
use StrictReturns\Option\Some;

#[CoversClass(Option::class)]
final class OptionTest extends TestCase
{
    #[Test]
    public function someReturnsASomeInstance(): void
    {
        $option = Option::some('payload');

        self::assertInstanceOf(Some::class, $option);
    }

    #[Test]
    public function someWrapsTheGivenValue(): void
    {
        $option = Option::some('payload');

        self::assertSame('payload', $option->value());
    }

    #[Test]
    public function someTreatsNullAsAPresentValue(): void
    {
        $option = Option::some(null);

        self::assertInstanceOf(Some::class, $option);
        self::assertNull($option->value());
    }

    #[Test]
    public function noneReturnsANoneInstance(): void
    {
        $option = Option::none();

        self::assertInstanceOf(None::class, $option);
    }

    #[Test]
    public function someReturnsANewInstancePerCall(): void
    {
        $first = Option::some('payload');
        $second = Option::some('payload');

        self::assertNotSame($first, $second);
    }

    #[Test]
    public function noneReturnsANewInstancePerCall(): void
    {
        $first = Option::none();
        $second = Option::none();

        self::assertNotSame($first, $second);
    }
}
