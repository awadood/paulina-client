<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class OutOfStockException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class OutOfStockException extends RuntimeException
{
    protected $code = 432;
}
