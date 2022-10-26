<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Http\Rules\LetterSpaceNumRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BookingRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class BookingRequest extends FormRequest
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
        $rules = [
            'billing_date' => ['required', 'date_format:Y-m-d'],
            'walked_in' => ['required', 'boolean'],
            'customer_id' => ['required', 'exists:App\Models\Customer,id'],

            'services.*.agenda_date' => ['required', 'date_format:Y-m-d'],
            'services.*.employee_preferred' => ['required', 'boolean'],
            'services.*.start_time' => ['required', 'date_format:H:i:s'],
            'services.*.end_time' => ['required', 'date_format:H:i:s'],
            'services.*.reserved_duration' => ['required', 'integer'],
            'services.*.payment_status' => ['required', 'exists:App\Models\BookingPaymentStatus,code'],
            'services.*.employee_id' => ['required', 'exists:App\Models\Employee,id,specialist,true'],
            'services.*.service_id' => ['required', 'exists:App\Models\Service,id'],

            'services.*.serviceStatuses.*.notes' => ['nullable', new LetterSpaceNumRule()],
            'services.*.serviceStatuses.*.status' => ['required', 'exists:App\Models\BookingStatus,code'],

            'id' => ['nullable', 'numeric', 'integer', 'gt:0'],
            'booking_id' => ['nullable', 'numeric', 'integer', 'gt:0'],
        ];

        return $rules;
    }
}
