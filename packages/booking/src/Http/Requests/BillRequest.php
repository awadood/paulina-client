<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Http\Rules\IntegerArrayRule;
use Illuminate\Foundation\Http\FormRequest;
use Paulina\Booking\Http\Rules\ProductItemsRule;
use Paulina\Booking\Http\Rules\ServiceItemsRule;

/**
 * Class BillRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class BillRequest extends FormRequest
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
            'services' => ['present', 'array', new ServiceItemsRule],
            'products' => ['present', 'array', new ProductItemsRule],
            'promotions' => ['present', new IntegerArrayRule()],
            'payment.cash' => ['required', 'numeric'],
            'payment.credit_card' => ['required', 'numeric'],
            'payment.debit_card' => ['required', 'numeric'],
            'notes' => ['string', 'nullable'],
            'gst' => ['numeric', 'nullable'],
            'vat' => ['numeric', 'nullable'],
            'custom_discount' => ['numeric', 'nullable'],
            'customer_id' => ['required', 'integer'],
            'notes' => ['present', 'string', 'nullable'],
        ];
    }
}
