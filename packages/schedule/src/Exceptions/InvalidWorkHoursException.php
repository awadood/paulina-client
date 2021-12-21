<?php
declare(strict_types=1);

namespace Paulina\Schedule\Exceptions;

use Exception;
use Throwable;

/**
 * Class InvalidWorkHours
 * @package Paulina\Schedule\Exceptions
 * @author Abdul Wadood
 */
class InvalidWorkHoursException extends Exception
{
    protected $code = 423;
}
