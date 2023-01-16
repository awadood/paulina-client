<?php

declare(strict_types=1);

namespace Paulina\Booking\Exceptions;

use RuntimeException;

/**
 * Class InvalidJournalException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class InvalidJournalException extends RuntimeException
{
    protected $code = 432;
}
