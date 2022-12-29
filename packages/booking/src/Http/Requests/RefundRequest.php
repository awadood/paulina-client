<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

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
        $paymentMethods = implode(',', [
            PaymentMethod::CASH,
            PaymentMethod::CREDIT_CARD,
            PaymentMethod::DEBIT_CARD
        ]);

        return [
            'booking_id' => ['required', 'integer', 'gt:0'],
            'reason' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'in:' . $paymentMethods],
            'tx_date' => ['required', 'date_format:Y-m-d'],
            'voucher_number' => ['required', 'integer', 'gt:0'],
        ];
    }
}
