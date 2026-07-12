<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Unit\Support;

use stdClass;

final readonly class Values
{
    /**
     * Representative payloads. Each row is one stable value so assertSame
     * checks scalar exactness and object identity (no coercion, no cloning).
     *
     * @return iterable<string, array{mixed}>
     */
    public static function all(): iterable
    {
        yield 'int zero' => [0];
        yield 'int positive' => [42];
        yield 'int negative' => [-7];
        yield 'float positive' => [3.14];
        yield 'float zero' => [0.0];
        yield 'string' => ['value'];
        yield 'empty string' => [''];
        yield 'numeric string' => ['0'];
        yield 'bool true' => [true];
        yield 'bool false' => [false];
        yield 'null' => [null];
        yield 'empty array' => [[]];
        yield 'list array' => [[1, 2, 3]];
        yield 'assoc array' => [['key' => 'value']];
        yield 'object' => [new stdClass()];
        yield 'closure' => [static function (): void {}];
    }
}
