<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class BookingState
 * @package App\Models
 * @author Abdul Wadood
 */
class BookingState extends AbstractModel
{
    public const SCHEDULED = 'SCHEDULED';
    public const ONGOING = 'ONGOING';
    public const OVERTIME = 'OVERTIME';
    public const NO_SHOW_UP = 'NO_SHOW_UP';
    public const COMPLETED = 'COMPLETED';
    public const CANCELED = 'CANCELED';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookingStatuses(): HasMany
    {
        return $this->hasMany(BookingStatus::class);
    }
}
