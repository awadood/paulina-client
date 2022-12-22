<?php

declare(strict_types=1);

namespace Paulina\Boooking\Exceptions;

use Exception;
use Throwable;

/**
 * Class BillableNotFoundException
 * @package Paulina\Boooking\Exceptions
 * @author Abdul Wadood
 */
class BillableNotFoundException extends Exception
{
    public function __construct(string $message = "Billable service/product not found", int $code = 430, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
