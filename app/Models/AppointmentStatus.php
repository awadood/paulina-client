<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class AppointmentStatus
 * @package App\Models
 * @author Abdul Wadood
 */
class AppointmentStatus extends Model
{
    use HasFactory;

    public const SCHEDULED = 'SCHEDULED';
    public const ONGOING = 'ONGOING';
    public const CLIENT_NOT_APPEARED = 'CLIENT_NOT_APPEARED';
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
    public function serviceStatuses(): HasMany
    {
        return $this->hasMany(AppointmentServiceStatus::class);
    }
}
