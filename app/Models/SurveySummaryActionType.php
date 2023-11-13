<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class SurveySummaryActionType
 * @package App\Models
 * @author Abdul Wadood
 */
class SurveySummaryActionType extends AbstractModel
{
    public const COMPLAINT = 'COMPLAINT';
    public const SUGGESTION = 'SUGGESTION';
    public const POSITIVE_COMMENT = 'POSITIVE_COMMENT';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
