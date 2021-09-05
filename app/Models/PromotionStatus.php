<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Class PromotionStatus
 * @package App\Models
 * @author Abdul Wadood
 */
class PromotionStatus extends AbstractModel
{
    public const SCHEDULED = 'SCHEDULED';
    public const ONGOING = 'ONGOING';
    public const COMPLETED = 'COMPLETED';
    public const CANCELED = 'CANCELED';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
