<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class RefundException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class RefundException extends RuntimeException
{
    protected $code = 434;
}
