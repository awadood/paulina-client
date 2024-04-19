<?php

declare(strict_types=1);

namespace App\Http\Rules;

use Closure;
use App\Repository\Contracts\ICoreConfigDataRepository;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\App;

/**
 * Class ServiceDurationRule
 * @package App\Http\Rules
 * @author Abdul Wadood
 */
class ServiceDurationRule implements ValidationRule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        /** @var ICoreConfigDataRepository $repository */
        $repository = app(ICoreConfigDataRepository::class);
        $configTSLength = $repository->getTimeSlotLength((int) session('client_id'));

        if (is_integer($value) && ((int) $value) % $configTSLength !== 0) {
            $fail(trans('validation.duration'));
        }
    }
}
