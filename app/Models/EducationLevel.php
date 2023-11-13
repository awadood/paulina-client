<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class EducationLevel
 * @package App\Models
 * @author Abdul Wadood
 */
class EducationLevel extends AbstractLogModel
{
    protected $fillable = ['title', 'priority'];

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'education_level_id');
    }
}
