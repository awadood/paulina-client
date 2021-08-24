<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Login
 * @package App\Models
 * @author Abdul Wadood
 */
class Login extends Model
{
    use HasFactory;

    protected $fillable = ['login_at', 'logout_at', 'user_id'];

    public $timestamps = false;
}
