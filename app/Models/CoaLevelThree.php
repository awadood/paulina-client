<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CoaLevelThree
 * @package App\Models
 * @author Abdul Wadood
 */
class CoaLevelThree extends Model
{
    protected $fillable = ['title', 'level_one_id', 'level_two_id'];

    protected $table = 'coa_level_3';

    protected $keyType = 'string';

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function levelTwo(): BelongsTo
    {
        return $this->belongsTo(CoaLevelTwo::class, 'level_two_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function levelOne(): BelongsTo
    {
        return $this->belongsTo(CoaLevelOne::class, 'level_one_id');
    }
}
