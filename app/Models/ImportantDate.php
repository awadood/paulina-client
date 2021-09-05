<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class ImportantDate
 * @package App\Models
 * @author Abdul Wadood
 */
class ImportantDate extends AbstractLogModel
{
    protected $fillable = ['title', 'active', 'client_id'];

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function legalDates(): HasMany
    {
        return $this->hasMany(LegalDate::class, 'date_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function marketingDates(): HasMany
    {
        return $this->hasMany(MarketingDate::class, 'date_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employeeDates(): HasMany
    {
        return $this->hasMany(EmployeeDate::class, 'date_id');
    }
}
