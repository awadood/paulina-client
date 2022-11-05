<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Http\Rules\LetterSpaceNumRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BookingServiceRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class BookingServiceRequest extends FormRequest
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
            'agenda_date' => ['required', 'date_format:Y-m-d'],
            'walked_in' => ['required', 'boolean'],
            'employee_preferred' => ['required', 'boolean'],
            'start_time' => ['required', 'date_format:H:i:s'],
            'end_time' => ['required', 'date_format:H:i:s'],
            'reserved_duration' => ['required', 'integer'],
            'notes' => ['nullable', new LetterSpaceNumRule()],

            'customer_id' => ['required', 'exists:App\Models\Customer,id'],
            'employee_id' => ['required', 'exists:App\Models\Employee,id,specialist,true'],
            'service_id' => ['required', 'exists:App\Models\Service,id'],
        ];

        if ($this->method() === 'put') {
            $rules['id'] = ['numeric', 'integer', 'gt:0'];
            $rules['booking_id'] = ['numeric', 'integer', 'gt:0'];
            $rules['payment_status'] = ['exists:App\Models\BookingPaymentStatus,code'];
            $rules['status'] = ['exists:App\Models\BookingStatus,code'];
        }

        return $rules;
    }
}
