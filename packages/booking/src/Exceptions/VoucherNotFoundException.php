<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class VoucherNotFoundException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class VoucherNotFoundException extends RuntimeException
{
    protected $code = 436;
}
