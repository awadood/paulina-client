<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class MaritalStatus
 * @package App\Models
 * @author Abdul Wadood
 */
class MaritalStatus extends AbstractModel
{
    public const DIVORCED = 'DIVORCED';
    public const MARRIED = 'MARRIED';
    public const SEPARATED = 'SEPARATED';
    public const SINGLE = 'SINGLE';
    public const UNDISCLOSED = 'UNDISCLOSED';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
