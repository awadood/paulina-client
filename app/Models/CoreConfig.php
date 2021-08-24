<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CoreConfig
 * @package App\Models
 * @author Abdul Wadood
 */
class CoreConfig extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'label', 'default_value', 'required_by_client', 'active', 'notes'];

    protected $table = 'core_config';

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coreConfigData(): HasMany
    {
        return $this->hasMany(CoreConfigData::class);
    }
}
