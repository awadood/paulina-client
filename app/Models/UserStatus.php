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
    public const ACTIVE = 'ACTIVE';
    public const TERMINATED = 'TERMINATED';
    public const BLOCKED_BY_ADMIN = 'BLOCKED_BY_ADMIN';
    public const BLOCKED_BY_CLIENT = 'BLOCKED_BY_CLIENT';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
