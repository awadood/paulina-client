<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Models\BookingStatus;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ServiceStatusRequest
 * @package Paulina\Booking\Http\Requests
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
            BookingStatus::SCHEDULED,
            BookingStatus::ONGOING,
            BookingStatus::COMPLETED,
            BookingStatus::CANCELED,
            BookingStatus::CLIENT_NOT_APPEARED,
        ]);

        return [
            'status' => ['required', 'string', 'max:255', 'in:' . $statuses],
            'notes' => ['string', 'max:255'],
        ];
    }
}
