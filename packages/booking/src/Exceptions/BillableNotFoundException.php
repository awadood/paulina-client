<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class BillableNotFoundException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class BillableNotFoundException extends RuntimeException
{
    protected $code = 430;
}
