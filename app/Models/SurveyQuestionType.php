<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SurveyQuestionType
 * @package App\Models
 * @author Abdul Wadood
 */
class SurveyQuestionType extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    public $timestamps = false;
}
