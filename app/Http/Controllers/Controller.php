<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * This controller offers the authorization based on permissions. Note that
 * each permission name is the route name. Any subclass will give access to
 * actions only and only if the authenticated user has the permission.
 *
 * @package App\Http\Controllers
 * @author Abdul Wadood
 */
abstract class Controller extends BaseController
{
    use AuthorizesRequests;
    use DispatchesJobs;
    use ValidatesRequests;

    /**
     * Execute an action on the controller.
     *
     * @param string $method
     * @param array $parameters
     * @return \Symfony\Component\HttpFoundation\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function callAction($method, $parameters): \Symfony\Component\HttpFoundation\Response
    {
        $this->isIllegalAttempt($parameters);

        $this->authorize(request()->route()->getName());

        return parent::callAction($method, $parameters);
    }

    /**
     * TODO consider taking some actions over illegal attempts to access models by hackers.
     *
     * @param $parameters
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function isIllegalAttempt($parameters): void
    {
        foreach ($parameters as $parameter) {
            if ($parameter instanceof Model && $parameter->client_id !== null) {
                if ($parameter->client_id !== (int) session('client_id')) {
                    throw new AuthorizationException();
                }
            }
        }
    }
}
