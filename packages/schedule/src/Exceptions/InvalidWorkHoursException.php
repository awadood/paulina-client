<?php

declare(strict_types=1);

namespace Paulina\Schedule\Exceptions;

use RuntimeException;

/**
 * Class InvalidWorkHours
 * @package Paulina\Schedule\Exceptions
 * @author Abdul Wadood
 */
class InvalidWorkHoursException extends RuntimeException
{
    protected $code = 423;
}
