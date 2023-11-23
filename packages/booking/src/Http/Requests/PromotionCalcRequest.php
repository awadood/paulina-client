<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Http\Rules\IntegerArrayRule;
use Illuminate\Foundation\Http\FormRequest;
use Paulina\Booking\Http\Rules\ProductItemsRule;

/**
 * Class PromotionCalcRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class PromotionCalcRequest extends FormRequest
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
        return [
            'customer_id' => ['required', 'integer'],
            'billing_date' => ['required', 'date_format:Y-m-d'],
            'services' => ['present', new IntegerArrayRule],
            'products' => ['present', new ProductItemsRule],
            'promotions' => ['present', new IntegerArrayRule],
        ];
    }
}
