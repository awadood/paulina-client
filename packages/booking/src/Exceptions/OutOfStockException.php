<?php

declare(strict_types=1);

namespace Paulina\Boooking\Exceptions;

use Exception;
use Throwable;

/**
 * Class OutOfStockException
 * @package Paulina\Boooking\Exceptions
 * @author Abdul Wadood
 */
class OutOfStockException extends Exception
{
    public function __construct(string $message = "Product out of stock", int $code = 432, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
