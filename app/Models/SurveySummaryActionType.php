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
    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    public $timestamps = false;
}
