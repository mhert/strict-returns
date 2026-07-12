<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Unit\Result;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Result\Ok;
use StrictReturns\Result\UnwrapException;
use StrictReturns\Tests\Unit\Support\Values;

#[CoversClass(Ok::class)]
final class OkTest extends TestCase
{
    #[Test]
    public function isOkReturnsTrue(): void
    {
        $ok = new Ok('value');

        // @mago-expect analysis:impossible-type-comparison(2),redundant-type-comparison(1)
        self::assertTrue($ok->isOk());
    }

    #[Test]
    public function isErrReturnsFalse(): void
    {
        $ok = new Ok('value');

        // @mago-expect analysis:impossible-type-comparison(1),redundant-type-comparison(1)
        self::assertFalse($ok->isErr());
    }

    #[Test]
    #[DataProviderExternal(Values::class, 'all')]
    public function valueReturnsTheExactWrappedValue(mixed $value): void
    {
        $ok = new Ok($value);

        self::assertSame($value, $ok->value());
    }

    #[Test]
    public function errorThrowsUnwrapException(): void
    {
        $ok = new Ok('value');

        $this->expectException(UnwrapException::class);

        $ok->error();
    }
}
