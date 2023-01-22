<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class VoucherMismatchException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class VoucherMismatchException extends RuntimeException
{
    protected $code = 436;
}
