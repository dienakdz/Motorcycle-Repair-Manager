<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class DiscountLimitExceededException extends Exception
{
    public function __construct()
    {
        parent::__construct('DISCOUNT_LIMIT_EXCEEDED');
    }
}
