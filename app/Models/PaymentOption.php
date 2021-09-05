<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Class PaymentOption
 * @package App\Models
 * @author Abdul Wadood
 */
class PaymentOption extends AbstractModel
{
    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    public $timestamps = false;
}
