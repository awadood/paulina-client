<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserStatus
 * @package App\Models
 * @author Abdul Wadood
 */
class UserStatus extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['code', 'name'];
    protected $primaryKey = 'code';
    protected $keyType = 'string';
}
