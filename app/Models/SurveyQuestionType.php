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
    public const MULTIPLE_CHOICE = 'MULTIPLE_CHOICE';
    public const SINGLE_CHOICE = 'SINGLE_CHOICE';
    public const TEXT = 'TEXT';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;
}
