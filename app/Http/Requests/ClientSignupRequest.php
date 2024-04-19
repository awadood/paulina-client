<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Rules\LetterSpaceRule;
use App\Http\Rules\PhoneNumberRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ClientSignupRequest
 *
 * @package App\Http\Requests
 * @author Abdul Wadood
 */
class ClientSignupRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', new LetterSpaceRule()],
            'contact_number' => ['required', new PhoneNumberRule()],
            'package_id' => ['required', 'integer'],
            'notes' => ['string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns', 'unique:App\Models\User,email'],
        ];
    }
}
