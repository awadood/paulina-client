<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use App\Models\BookingState;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class StateChangeRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class StateChangeRequest extends FormRequest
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
            BookingState::SCHEDULED,
            BookingState::ONGOING,
            BookingState::COMPLETED,
            BookingState::CANCELED,
            BookingState::NO_SHOW_UP,
        ]);

        return [
            'state_code' => ['required', 'in:' . $statuses],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
