<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StrictReturns\Option\None;
use StrictReturns\Option\Some;
use StrictReturns\Option\UnwrapException;
use StrictReturns\Tests\Integration\Fixtures\Users\InMemoryUserRepository;
use StrictReturns\Tests\Integration\Fixtures\Users\User;

#[CoversNothing]
final class UserRepositoryScenarioTest extends TestCase
{
    #[Test]
    public function findByEmailReturnsSomeForKnownUser(): void
    {
        $ada = new User('ada@example.com', 'Ada');
        $repository = new InMemoryUserRepository($ada);

        $found = $repository->findByEmail('ada@example.com');

        self::assertInstanceOf(Some::class, $found);
        self::assertSame($ada, $found->value());
    }

    #[Test]
    public function findByEmailReturnsNoneForUnknownUser(): void
    {
        $repository = $this->repository();

        $found = $repository->findByEmail('grace@example.com');

        self::assertInstanceOf(None::class, $found);
    }

    #[Test]
    public function unwrappingNoneThrows(): void
    {
        $repository = $this->repository();
        $found = $repository->findByEmail('grace@example.com');

        $this->expectException(UnwrapException::class);

        $found->value();
    }

    private function repository(): InMemoryUserRepository
    {
        return new InMemoryUserRepository(new User('ada@example.com', 'Ada'));
    }
}
