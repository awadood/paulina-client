<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AbstractModel
 * @package App\Models
 * @author Abdul Wadood
 */
abstract class AbstractModel extends Model
{
    use HasFactory;
}
