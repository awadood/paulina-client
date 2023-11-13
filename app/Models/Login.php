<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Class Login
 * @package App\Models
 * @author Abdul Wadood
 */
class Login extends AbstractModel
{
    protected $fillable = ['login_at', 'logout_at', 'user_id'];

    public $timestamps = false;
}
