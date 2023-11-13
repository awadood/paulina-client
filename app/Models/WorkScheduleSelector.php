<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class WorkScheduleSelector
 * @package App\Models
 * @author Abdul Wadood
 */
class WorkScheduleSelector extends AbstractModel
{
    public const HOLIDAY = 'HOLIDAY';
    public const DATE = 'DATE';
    public const DAY = 'DAY';
    public const DEFAULT = 'DEFAULT';

    protected $fillable = ['code', 'name', 'description', 'priority'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
