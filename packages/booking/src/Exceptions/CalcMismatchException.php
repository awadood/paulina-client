<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class CalcMismatchException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class CalcMismatchException extends RuntimeException
{
    protected $code = 431;
}
