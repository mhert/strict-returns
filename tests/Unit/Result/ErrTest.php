<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Unit\Result;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Result\Err;
use StrictReturns\Result\UnwrapException;
use StrictReturns\Tests\Unit\Support\Values;

#[CoversClass(Err::class)]
final class ErrTest extends TestCase
{
    #[Test]
    public function isErrReturnsTrue(): void
    {
        $err = new Err('boom');

        // @mago-expect analysis:impossible-type-comparison(2),redundant-type-comparison(1)
        self::assertTrue($err->isErr());
    }

    #[Test]
    public function isOkReturnsFalse(): void
    {
        $err = new Err('boom');

        // @mago-expect analysis:impossible-type-comparison(1),redundant-type-comparison(1)
        self::assertFalse($err->isOk());
    }

    #[Test]
    #[DataProviderExternal(Values::class, 'all')]
    public function errorReturnsTheExactWrappedError(mixed $error): void
    {
        $err = new Err($error);

        self::assertSame($error, $err->error());
    }

    #[Test]
    public function valueThrowsUnwrapException(): void
    {
        $err = new Err('boom');

        $this->expectException(UnwrapException::class);

        $err->value();
    }
}
