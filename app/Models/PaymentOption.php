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
    public const CASH = 'CASH';
    public const CHEQUE = 'CHEQUE';
    public const CREDIT_CARD = 'CREDIT_CARD';
    public const DEBIT_CARD = 'DEBIT_CARD';
    public const JV_TRANSACTION = 'JV_TRANSACTION';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
