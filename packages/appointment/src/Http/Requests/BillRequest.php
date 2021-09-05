<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Requests;

use App\Http\Rules\IntegerArrayRule;
use Illuminate\Foundation\Http\FormRequest;
use Paulina\Appointment\Http\Rules\BillItemsRule;

/**
 * Class BillRequest
 * @package Paulina\Appointment\Http\Requests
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
            'appointment_id' => ['required', 'integer'],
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
