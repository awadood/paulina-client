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
    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
