<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class IncomeSource
 * @package App\Models
 * @author Abdul Wadood
 */
class IncomeSource extends AbstractModel
{
    public const SALON = 'SALON';
    public const SPA = 'SPA';
    public const PRODUCT = 'PRODUCT';
    public const PACKAGE = 'PACKAGE';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
