<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Requests;

use App\Models\AppointmentPaymentStatus;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class PaymentStatusRequest
 * @package Paulina\Appointment\Http\Requests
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
            AppointmentPaymentStatus::PAID_CASH,
            AppointmentPaymentStatus::PAID_CREDIT_CARD,
            AppointmentPaymentStatus::PAID_DEBIT_CARD,
            AppointmentPaymentStatus::UNPAID,
            AppointmentPaymentStatus::REFUNDED,
        ]);

        return [
            'status' => ['required', 'string', 'max:255', 'in:' . $statuses],
        ];
    }
}
