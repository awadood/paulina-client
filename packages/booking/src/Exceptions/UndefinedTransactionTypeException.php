<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class UndefinedTransactionTypeException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class UndefinedTransactionTypeException extends RuntimeException
{
    protected $code = 435;
}
