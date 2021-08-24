<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SpecialistRequest
 * @package Paulina\Appointment\Http\Requests
 * @author Abdul Wadood
 */
class SpecialistRequest extends FormRequest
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
            'employee_id' => ['required', 'integer'],
            'employee_preferred' => ['required', 'boolean'],
        ];
    }
}
