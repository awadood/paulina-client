<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CoaLevelTwo
 * @package App\Models
 * @author Abdul Wadood
 */
class CoaLevelTwo extends Model
{
    protected $fillable = ['title', 'level_one_id'];

    protected $table = 'coa_level_2';

    protected $keyType = 'string';

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function levelOne(): BelongsTo
    {
        return $this->belongsTo(CoaLevelOne::class, 'level_one_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function levelThree(): HasMany
    {
        return $this->hasMany(CoaLevelThree::class, 'level_two_id');
    }
}
