<?php
declare(strict_types=1);

namespace Paulina\Promotion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Paulina\Promotion\Http\Rules\PromotionCriteriaRule;

/**
 * Class PromotionRequest
 * @package Paulina\Http\Requests
 * @author Abdul Wadood
 */
class PromotionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return $rules = [
            'description' => ['required', 'string'],
            'from_date' => ['required', 'date', 'date_format:Y-m-d'],
            'to_date' => ['required', 'date', 'date_format:Y-m-d'],
            'uses_per_customer' => ['integer'],
            'sort_order' => ['integer'],
            'rules_serialized' => ['required', new PromotionCriteriaRule()],
        ];
    }
}
