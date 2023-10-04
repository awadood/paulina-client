<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class PaymentMethod
 * @package App\Models
 * @author Abdul Wadood
 */
class PaymentMethod extends AbstractModel
{
    public const CASH = 'CASH';
    public const CHEQUE = 'CHEQUE';
    public const CREDIT_CARD = 'CREDIT_CARD';
    public const DEBIT_CARD = 'DEBIT_CARD';
    public const JOURNAL_VOUCHER = 'JOURNAL_VOUCHER';
    public const TRANSFER = 'TRANSFER';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
