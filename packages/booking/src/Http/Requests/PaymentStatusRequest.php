<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Models\BookingPaymentStatus;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class PaymentStatusRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class PaymentStatusRequest extends FormRequest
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
        $statuses = implode(',', [
            BookingPaymentStatus::PAID_CASH,
            BookingPaymentStatus::PAID_CREDIT_CARD,
            BookingPaymentStatus::PAID_DEBIT_CARD,
            BookingPaymentStatus::UNPAID,
            BookingPaymentStatus::REFUNDED,
        ]);

        return [
            'status' => ['required', 'string', 'max:255', 'in:' . $statuses],
        ];
    }
}
