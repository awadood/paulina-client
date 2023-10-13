<?php

declare(strict_types=1);

namespace Paulina\Promotion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class PatchUpdateRequest
 * @package Paulina\Http\Requests
 * @author Abdul Wadood
 */
class PatchUpdateRequest extends FormRequest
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
            'patch' => ['required', 'string', 'in:renew,start,stop'],
            'from_date' => ['exclude_unless:patch,renew', 'required', 'date', 'date_format:Y-m-d H:i:s'],
            'to_date' => ['exclude_unless:patch,renew', 'required', 'date', 'date_format:Y-m-d H:i:s'],
        ];
    }
}
