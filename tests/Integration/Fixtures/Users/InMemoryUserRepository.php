<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration\Fixtures\Users;

use StrictReturns\Option\Option;

use function array_column;
use function array_key_exists;

final readonly class InMemoryUserRepository
{
    /** @var array<string, User> */
    private array $usersByEmail;

    public function __construct(User ...$users)
    {
        $this->usersByEmail = array_column($users, null, 'email');
    }

    /**
     * @return Option<User>
     */
    public function findByEmail(string $email): Option
    {
        if (!array_key_exists($email, $this->usersByEmail)) {
            return Option::none();
        }

        return Option::some($this->usersByEmail[$email]);
    }
}
