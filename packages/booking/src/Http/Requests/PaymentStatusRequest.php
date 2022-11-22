<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Models\PaymentStatus;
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
            PaymentStatus::PAID_CASH,
            PaymentStatus::PAID_CREDIT_CARD,
            PaymentStatus::PAID_DEBIT_CARD,
            PaymentStatus::UNPAID,
            PaymentStatus::REFUNDED,
        ]);

        return [
            'payment_status' => ['required', 'string', 'in:' . $statuses],
        ];
    }
}
