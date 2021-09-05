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
    public const TOTAL_APPOINTMENT_SERVICES = 'TOTAL_APPOINTMENT_SERVICES';
    public const CANCELED_APPOINTMENT_SERVICES = 'CANCELED_APPOINTMENT_SERVICES';
    public const REFUNDED_APPOINTMENT_SERVICES = 'REFUNDED_APPOINTMENT_SERVICES';
    public const TOTAL_PURCHASED_PRODUCTS = 'TOTAL_PURCHASED_PRODUCTS';
    public const TOTAL_PAYMENT = 'TOTAL_PAYMENT';
    public const OUTSTANDING_BALANCE = 'OUTSTANDING_BALANCE';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
