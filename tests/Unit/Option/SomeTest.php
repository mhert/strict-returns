<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Unit\Option;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Option\Some;
use StrictReturns\Tests\Unit\Support\Values;

#[CoversClass(Some::class)]
final class SomeTest extends TestCase
{
    #[Test]
    public function isSomeReturnsTrue(): void
    {
        $some = new Some('value');

        // @mago-expect analysis:impossible-type-comparison(2),redundant-type-comparison(1)
        self::assertTrue($some->isSome());
    }

    #[Test]
    public function isNoneReturnsFalse(): void
    {
        $some = new Some('value');

        // @mago-expect analysis:impossible-type-comparison(1),redundant-type-comparison(1)
        self::assertFalse($some->isNone());
    }

    #[Test]
    #[DataProviderExternal(Values::class, 'all')]
    public function valueReturnsTheExactWrappedValue(mixed $value): void
    {
        $some = new Some($value);

        self::assertSame($value, $some->value());
    }
}
