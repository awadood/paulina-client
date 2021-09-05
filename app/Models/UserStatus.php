<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Class UserStatus
 * @package App\Models
 * @author Abdul Wadood
 */
class UserStatus extends AbstractModel
{
    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
