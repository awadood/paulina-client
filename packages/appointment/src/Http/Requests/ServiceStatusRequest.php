<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Requests;

use App\Models\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ServiceStatusRequest
 * @package Paulina\Appointment\Http\Requests
 * @author Abdul Wadood
 */
class ServiceStatusRequest extends FormRequest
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
            AppointmentStatus::SCHEDULED,
            AppointmentStatus::ONGOING,
            AppointmentStatus::COMPLETED,
            AppointmentStatus::CANCELED,
            AppointmentStatus::CLIENT_NOT_APPEARED,
        ]);

        return [
            'status' => ['required', 'string', 'max:255', 'in:' . $statuses],
            'notes' => ['string', 'max:255'],
        ];
    }
}
