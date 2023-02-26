<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Models\BookingState;
use App\Models\PaymentStatus;
use App\Http\Rules\LetterSpaceNumRule;
use App\Http\Rules\PhoneNumberRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BookingRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class BookingRequest extends FormRequest
{
    protected array $bookingStates = [
        BookingState::SCHEDULED,
        BookingState::ONGOING,
        BookingState::COMPLETED,
        BookingState::CANCELED,
        BookingState::NO_SHOW_UP,
    ];

    private array $paymentStatuses = [
        PaymentStatus::PAID_CASH,
        PaymentStatus::PAID_CREDIT_CARD,
        PaymentStatus::PAID_DEBIT_CARD,
        PaymentStatus::UNPAID,
        PaymentStatus::REFUNDED,
    ];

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
        $rules = [
            'tx_date' => ['nullable', 'date_format:Y-m-d'],
            'voucher_number' => ['nullable', 'integer', 'gt:0'],
            'agenda_date' => ['required', 'date_format:Y-m-d'],
            'walked_in' => ['required', 'boolean'],
            'employee_preferred' => ['required', 'boolean'],
            'start_time' => ['required', 'date_format:H:i:s'],
            'end_time' => ['required', 'date_format:H:i:s'],
            'reserved_duration' => ['required', 'integer', 'gt:0'],
            'customer_name' => ['required', new LetterSpaceNumRule],
            'contact_number' => ['required', new PhoneNumberRule],
            'conditions' => ['nullable', new LetterSpaceNumRule],

            'employee_id' => ['required', 'exists:App\Models\Employee,id,specialist,true'],
            'service_id' => ['required', 'exists:App\Models\Service,id'],
            'customer_id' => ['exclude_if:customer_id,0', 'required', 'exists:App\Models\Customer,id'],
        ];

        // No need to add id in payload as it is in route binding.
        $nullableOrRequired = $this->method() === 'PUT' ? 'required' : 'nullable';
        $rules['current_state'] = [$nullableOrRequired, 'in:' . implode(',', $this->bookingStates)];
        $rules['payment_status'] = [$nullableOrRequired, 'in:' . implode(',', $this->paymentStatuses)];

        return $rules;
    }
}
