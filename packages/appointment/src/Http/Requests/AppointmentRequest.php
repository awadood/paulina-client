<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Requests;

use App\Http\Rules\LetterSpaceNumRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class AppointmentRequest
 * @package Paulina\Appointment\Http\Requests
 * @author Abdul Wadood
 */
class AppointmentRequest extends FormRequest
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
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'walked_in' => ['required', 'boolean'],
            'customer_id' => ['required', 'exists:App\Models\Customer,id'],

            'services.*.agenda_date' => ['required', 'date_format:Y-m-d'],
            'services.*.employee_preferred' => ['required', 'boolean'],
            'services.*.start_time' => ['required', 'date_format:H:i:s'],
            'services.*.end_time' => ['required', 'date_format:H:i:s'],
            'services.*.duration_calculated' => ['required', 'integer'],
            'services.*.duration_reserved' => ['required', 'integer'],
            'services.*.payment_status' => ['required', 'exists:App\Models\AppointmentPaymentStatus,code'],
            'services.*.employee_id' => ['required', 'exists:App\Models\Employee,id'],
            'services.*.service_id' => ['required', 'exists:App\Models\Service,id'],

            'services.*.serviceStatuses.*.notes' => [new LetterSpaceNumRule()],
            'services.*.serviceStatuses.*.status' => ['required', 'exists:App\Models\AppointmentStatus,code'],
        ];
    }
}
