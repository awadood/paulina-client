<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class LegalDate
 * @package App\Models
 * @author Abdul Wadood
 */
class LegalDate extends AbstractLogModel
{
    protected $fillable = ['date', 'description', 'notify_before_days', 'date_id', 'client_id'];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function importantDate(): BelongsTo
    {
        return $this->belongsTo(ImportantDate::class, 'date_id');
    }
}
