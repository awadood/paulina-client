<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CoreConfigData
 * @package App\Models
 * @author Abdul Wadood
 */
class CoreConfigData extends AbstractLogModel
{
    protected $fillable = ['config_value', 'core_config_code', 'client_id'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function coreConfig(): BelongsTo
    {
        return $this->belongsTo(CoreConfig::class);
    }
}
