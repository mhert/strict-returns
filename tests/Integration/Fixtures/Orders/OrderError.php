<?php

declare(strict_types = 1);

namespace StrictReturns\Tests\Integration\Fixtures\Orders;

enum OrderError
{
    case UnknownUser;
    case InvalidQuantity;
}
