<?php

declare(strict_types=1);

namespace Paulina\Boooking\Exceptions;

use Exception;

/**
 * Class InvalidJournalException
 * @package Paulina\Boooking\Exceptions
 * @author Abdul Wadood
 */
class InvalidJournalException extends Exception
{
    protected $code = 431;
}
