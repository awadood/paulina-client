<?php
declare(strict_types=1);

namespace App\Http\Rules;

use App\Repository\Contracts\ICoreConfigDataRepository;
use Illuminate\Contracts\Validation\Rule;

/**
 * Class ServiceDurationRule
 * @package App\Http\Rules
 * @author Abdul Wadood
 */
class ServiceDurationRule implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed $value
     * @return bool
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function passes($attribute, $value)
    {
        /** @var ICoreConfigDataRepository $repository */
        $repository = app()->make(ICoreConfigDataRepository::class);
        $configTSLength = $repository->getTimeSlotLength((int) session('client_id'));
        return is_integer($value) && ((int) $value) % $configTSLength === 0;
    }

    /**
     * Get the validation error message.
     * It uses the translation files for the message.
     *
     * @return string
     */
    public function message()
    {
        return trans('validation.duration');
    }
}
