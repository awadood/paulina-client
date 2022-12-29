<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class PriceMismatchException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class PriceMismatchException extends RuntimeException
{
    protected $code = 434;
}
