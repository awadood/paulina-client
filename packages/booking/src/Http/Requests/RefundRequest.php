<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Http\Rules\IntegerArrayRule;
use App\Models\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Paulina\Booking\Http\Rules\ProductItemsRule;
use Paulina\Booking\Http\Rules\ServiceItemsRule;

/**
 * Class RefundRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class RefundRequest extends FormRequest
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
            'tx_date' => ['required', 'date_format:Y-m-d'],
            'bill_id' => ['required', 'integer', 'gt:0'],
            'services' => ['present', 'array', new IntegerArrayRule],
            'products' => ['present', 'array', new IntegerArrayRule],
            'subtotal' => ['required', 'numeric', 'gte:0'],
            'total' => ['required', 'numeric', 'gte:0'],
            'notes' => ['required', 'string', 'max:255'],
        ];
    }
}
