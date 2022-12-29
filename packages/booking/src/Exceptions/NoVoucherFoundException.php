<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class NoVoucherFoundException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class NoVoucherFoundException extends RuntimeException
{
    protected $code = 432;
}
