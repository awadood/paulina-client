<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PaymentOption
 * @package App\Models
 * @author Abdul Wadood
 */
class PaymentOption extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    public $timestamps = false;
}
