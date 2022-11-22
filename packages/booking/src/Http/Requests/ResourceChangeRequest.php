<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ResourceChangeRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class ResourceChangeRequest extends FormRequest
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
            'start_time' => ['required', 'date_format:H:i:s'],
            'end_time' => ['required', 'date_format:H:i:s'],
            'reserved_duration' => ['required', 'integer', 'gt:0'],
            'employee_id' => ['required', 'integer'],
        ];
    }
}
