<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Http\Rules\IntegerArrayRule;
use Illuminate\Foundation\Http\FormRequest;
use Paulina\Booking\Http\Rules\BillItemsRule;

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
            'booking_id' => ['required', 'integer'],
            'promotions' => ['required', new IntegerArrayRule()],
            'discounts' => ['required', new IntegerArrayRule()],
            'notes' => ['string', 'nullable'],
            'services' => [new BillItemsRule()],
            'products' => [new BillItemsRule()],
            'custom_discount' => ['required', 'numeric', 'nullable'],
            'gst' => ['numeric', 'nullable'],
            'vat' => ['numeric', 'nullable'],
        ];
    }
}
