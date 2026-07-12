<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Result\Err;
use StrictReturns\Result\Ok;
use StrictReturns\Tests\Integration\Fixtures\Orders\OrderError;
use StrictReturns\Tests\Integration\Fixtures\Orders\OrderService;
use StrictReturns\Tests\Integration\Fixtures\Users\InMemoryUserRepository;
use StrictReturns\Tests\Integration\Fixtures\Users\User;

#[CoversNothing]
final class OrderPricingScenarioTest extends TestCase
{
    #[Test]
    public function pricesOrderForKnownUser(): void
    {
        $service = $this->service();

        $result = $service->priceFor('ada@example.com', 3);

        self::assertInstanceOf(Ok::class, $result);
        self::assertSame(30, $result->value());
    }

    #[Test]
    public function rejectsUnknownUser(): void
    {
        $service = $this->service();

        $result = $service->priceFor('grace@example.com', 3);

        self::assertInstanceOf(Err::class, $result);
        self::assertSame(OrderError::UnknownUser, $result->error());
    }

    #[Test]
    public function rejectsInvalidQuantity(): void
    {
        $service = $this->service();

        $result = $service->priceFor('ada@example.com', 0);

        self::assertInstanceOf(Err::class, $result);
        self::assertSame(OrderError::InvalidQuantity, $result->error());
    }

    #[Test]
    public function consumerExhaustivelyMatchesError(): void
    {
        $service = $this->service();

        $result = $service->priceFor('grace@example.com', 3);

        self::assertInstanceOf(Err::class, $result);

        // @mago-expect analysis:mixed-assignment
        $error = $result->error();

        self::assertInstanceOf(OrderError::class, $error);

        $message = match ($error) {
            OrderError::UnknownUser => 'no such user',
            OrderError::InvalidQuantity => 'bad quantity'
        };

        self::assertSame('no such user', $message);
    }

    private function service(): OrderService
    {
        return new OrderService(new InMemoryUserRepository(new User('ada@example.com', 'Ada')));
    }
}
