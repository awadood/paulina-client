<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Paulina\User\Transformers\UserTransformer;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class LoginResponse
 * @package App\Http\Responses
 * @author Abdul Wadood
 */
class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\Response|\Illuminate\Http\RedirectResponse
     */
    public function toResponse($request): Response|RedirectResponse
    {
        if ($request->wantsJson()) {
            $user = User::with('client')->with('permissions')->find($request->user()->id);

            //as it is needed to load permissions in transformer therefore we are setting team id.
            app(PermissionRegistrar::class)->setPermissionsTeamId($user->client_id ?? 0);

            $transformedUser = fractal($user, UserTransformer::class)->toArray();

            // set session values here if any.
            session(['user_id' => $user->id]);
            session(['client_id' => $user->client?->id]);
            session(['config' => $transformedUser['config']]);

            return response()->json(['user' => $transformedUser]);
        }

        return redirect()->intended(config('fortify.home'));
    }
}
