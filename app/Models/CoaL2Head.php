<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoaL2Head extends Model
{
    public $timestamps = false;

    protected $fillable = ['id', 'title', 'level_one_id'];
}
