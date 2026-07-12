<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration\Fixtures\Orders;

use StrictReturns\Option\None;
use StrictReturns\Option\Some;
use StrictReturns\Result\Result;
use StrictReturns\Tests\Integration\Fixtures\Users\InMemoryUserRepository;

final readonly class OrderService
{
    private const int UNIT_PRICE = 10;

    public function __construct(
        private InMemoryUserRepository $users
    ) {
    }

    /**
     * @return Result<int, OrderError>
     */
    public function priceFor(string $email, int $quantity): Result
    {
        if ($quantity <= 0) {
            return Result::err(OrderError::InvalidQuantity);
        }

        $user = $this->users->findByEmail($email);

        return match ($user::class) {
            Some::class => Result::ok($quantity * self::UNIT_PRICE),
            None::class => Result::err(OrderError::UnknownUser)
        };
    }
}
