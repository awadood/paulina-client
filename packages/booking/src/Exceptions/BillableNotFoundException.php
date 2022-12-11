<?php

declare(strict_types=1);

namespace Paulina\Boooking\Exceptions;

use Exception;

/**
 * Class BillableNotFoundException
 * @package Paulina\Boooking\Exceptions
 * @author Abdul Wadood
 */
class BillableNotFoundException extends Exception
{
    protected $code = 430;
}
