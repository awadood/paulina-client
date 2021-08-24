<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WorkScheduleSelector
 * @package App\Models
 * @author Abdul Wadood
 */
class WorkScheduleSelector extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'description', 'priority'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
