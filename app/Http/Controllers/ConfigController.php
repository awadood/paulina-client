<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

/**
 * Class ConfigController
 * @package App\Http\Controllers
 * @author Abdul Wadood
 */
class ConfigController extends Controller
{
    /**
     * It provides with the csrf token.
     *
     * @return array
     */
    final public function fetchCsrf(): array
    {
        return ['csrf_token' => csrf_token()];
    }

    /**
     * It provides with the list of genders.
     *
     * @return array
     */
    final public function genders(): array
    {
        return [
            trans('system.gender.female'),
            trans('system.gender.male'),
            trans('system.gender.neuter'),
            trans('system.gender.undisclosed'),
        ];
    }
}
