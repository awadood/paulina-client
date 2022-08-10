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
    public const SYSTEM_USER = 'SYSTEM_USER';
    public const TERMINATED = 'TERMINATED';
    public const SUSPENDED = 'SUSPENDED';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
