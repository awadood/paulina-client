<?php

declare(strict_types=1);

namespace Paulina\Boooking\Exceptions;

use Exception;

/**
 * Class OutOfStockException
 * @package Paulina\Boooking\Exceptions
 * @author Abdul Wadood
 */
class OutOfStockException extends Exception
{
    protected $code = 432;
}
