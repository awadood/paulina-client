<?php
declare(strict_types=1);

namespace Paulina\Schedule\Http\Requests;

use App\Http\Rules\LetterSpaceNumRule;
use App\Util\Constant;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ScheduleRequest
 * @package Paulina\Http\Requests
 * @author Abdul Wadood
 */
class ScheduleRequest extends FormRequest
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
        $selectors = [
            Constant::SCHEDULE_DAY,
            Constant::SCHEDULE_DATE,
            Constant::SCHEDULE_DEFAULT,
            Constant::SCHEDULE_HOLIDAY,
        ];
        $days = [
            Constant::SUNDAY,
            Constant::MONDAY,
            Constant::TUESDAY,
            Constant::WEDNESDAY,
            Constant::THURSDAY,
            Constant::FRIDAY,
            Constant::SATURDAY,
        ];
        $rules = [
            'title' => ['required', new LetterSpaceNumRule()],
            'selector' => ['required', 'in:' . implode(',', $selectors)],
            'effective_from' => [
                'exclude_if:selector,'.Constant::SCHEDULE_DEFAULT,
                'exclude_if:selector,'.Constant::SCHEDULE_DAY,
                'required',
                'date_format:Y-m-d'
            ],
            'effective_to' => [
                'exclude_if:selector,'.Constant::SCHEDULE_DEFAULT,
                'exclude_if:selector,'.Constant::SCHEDULE_DAY,
                'required',
                'date_format:Y-m-d'
            ],
            'day_name' => [
                'exclude_if:selector,'.Constant::SCHEDULE_DEFAULT,
                'exclude_if:selector,'.Constant::SCHEDULE_DATE,
                'exclude_if:selector,'.Constant::SCHEDULE_HOLIDAY,
                'required',
                'in:' . implode(',', $days)
            ],
            'work_hours' => ['exclude_if:selector,'.Constant::SCHEDULE_HOLIDAY, 'array'],
            'work_hours.*.start_time' => ['required', 'date_format:H:i:s'],
            'work_hours.*.end_time' => ['required', 'date_format:H:i:s'],
        ];

        if ($this->method() === 'PUT') {
            $rules['active'] = ['required', 'boolean'];
        }

        return $rules;
    }
}
