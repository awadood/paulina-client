<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CoaLevelOne
 * @package App\Models
 * @author Abdul Wadood
 */
class CoaLevelOne extends Model
{
    protected $fillable = ['title'];

    protected $table = 'coa_level_1';

    protected $keyType = 'string';

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function levelTwo(): HasMany
    {
        return $this->hasMany(CoaLevelTwo::class, 'level_one_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function levelThree(): HasMany
    {
        return $this->hasMany(CoaLevelThree::class, 'level_one_id');
    }
}
