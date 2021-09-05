<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Class SurveyQuestionType
 * @package App\Models
 * @author Abdul Wadood
 */
class SurveyQuestionType extends AbstractModel
{
    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    public $timestamps = false;
}
