<?php

declare(strict_types=1);

namespace Paulina\Boooking\Exceptions;

use Exception;
use Throwable;

/**
 * Class InvalidJournalException
 * @package Paulina\Boooking\Exceptions
 * @author Abdul Wadood
 */
class InvalidJournalException extends Exception
{
    public function __construct(string $message = "Invalid journal entry", int $code = 431, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
