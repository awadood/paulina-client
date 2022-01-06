<?php
declare(strict_types=1);

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Paulina\User\Transformers\UserTransformer;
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

            // set session values here if any.
            session(['user_id' => $user->id]);
            session(['client_id' => $user->client?->id]);

            //as it is needed to load permissions in transformer therefore we are setting team id.
            $teamId = $user->is_client || !$user->client ? 0 : $user->client->id;
            app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId($teamId);

            return response()->json([
                'user' => fractal($user, UserTransformer::class)->toArray(),
                'csrf_token' => csrf_token(),
            ]);
        }

        return redirect()->intended(config('fortify.home'));
    }
}
