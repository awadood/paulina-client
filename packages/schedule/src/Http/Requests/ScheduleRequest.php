<?php
declare(strict_types=1);

namespace Paulina\Schedule\Http\Requests;

use App\Http\Rules\LetterSpaceNumRule;
use App\Models\WorkScheduleSelector;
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
            WorkScheduleSelector::DAY,
            WorkScheduleSelector::DATE,
            WorkScheduleSelector::DEFAULT,
            WorkScheduleSelector::HOLIDAY,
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
                'exclude_if:selector,'.WorkScheduleSelector::DEFAULT,
                'exclude_if:selector,'.WorkScheduleSelector::DAY,
                'required',
                'date_format:Y-m-d'
            ],
            'effective_to' => [
                'exclude_if:selector,'.WorkScheduleSelector::DEFAULT,
                'exclude_if:selector,'.WorkScheduleSelector::DAY,
                'required',
                'date_format:Y-m-d'
            ],
            'day_name' => [
                'exclude_if:selector,'.WorkScheduleSelector::DEFAULT,
                'exclude_if:selector,'.WorkScheduleSelector::DATE,
                'exclude_if:selector,'.WorkScheduleSelector::HOLIDAY,
                'required',
                'in:' . implode(',', $days)
            ],
            'work_hours' => ['exclude_if:selector,'.WorkScheduleSelector::HOLIDAY, 'array'],
            'work_hours.*.start_time' => ['required', 'date_format:H:i:s'],
            'work_hours.*.end_time' => ['required', 'date_format:H:i:s'],
        ];

        if ($this->method() === 'PUT') {
            $rules['active'] = ['required', 'boolean'];
        }

        return $rules;
    }
}
