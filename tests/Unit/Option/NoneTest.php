<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Unit\Option;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Option\None;
use StrictReturns\Option\UnwrapException;

#[CoversClass(None::class)]
final class NoneTest extends TestCase
{
    #[Test]
    public function isNoneReturnsTrue(): void
    {
        $none = new None();

        // @mago-expect analysis:impossible-type-comparison(2),redundant-type-comparison(1)
        self::assertTrue($none->isNone());
    }

    #[Test]
    public function isSomeReturnsFalse(): void
    {
        $none = new None();

        // @mago-expect analysis:impossible-type-comparison(1),redundant-type-comparison(1)
        self::assertFalse($none->isSome());
    }

    #[Test]
    public function valueThrowsUnwrapException(): void
    {
        $none = new None();

        $this->expectException(UnwrapException::class);

        $none->value();
    }
}
