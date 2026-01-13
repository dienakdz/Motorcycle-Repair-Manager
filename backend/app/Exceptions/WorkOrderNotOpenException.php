<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class WorkOrderNotOpenException extends Exception
{
    public function __construct()
    {
        parent::__construct('WORK_ORDER_NOT_OPEN');
    }
}
