<?php

declare(strict_types=1);

namespace Paulina\Promotion\Exceptions;

use RuntimeException;

/**
 * Class VoucherNotFoundException
 * @package Paulina\Booking\Exceptions
 * @author Abdul Wadood
 */
class PromotionNotApplicableException extends RuntimeException
{
    protected $code = 438;
}
