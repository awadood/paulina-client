<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class Attribute
 * @package App\Models
 * @author Abdul Wadood
 */
class Attribute extends AbstractModel
{
    public const TOTAL_BOOKING_SERVICES = 'TOTAL_BOOKING_SERVICES';
    public const CANCELED_BOOKING_SERVICES = 'CANCELED_BOOKING_SERVICES';
    public const REFUNDED_BOOKING_SERVICES = 'REFUNDED_BOOKING_SERVICES';
    public const TOTAL_PURCHASED_PRODUCTS = 'TOTAL_PURCHASED_PRODUCTS';
    public const TOTAL_PAYMENT = 'TOTAL_PAYMENT';
    public const OUTSTANDING_BALANCE = 'OUTSTANDING_BALANCE';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
