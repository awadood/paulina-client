<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CreateAdminUser;
use App\Actions\CreateClientUser;
use App\Actions\CreateEmployeeUser;
use App\Util\Constant;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Paulina\User\Transformers\UserTransformer;

/**
 * Class UserController
 * @package App\Http\Controllers
 * @author Abdul Wadood
 */
class UserController extends Controller
{
    /**
     * It creates a new user whether it is admin or client, or employee. It
     * uses actions <code>CreateAdminUser</code>,
     * <code>CreateClientUser</code>, <code>CreateEmployeeUser</code>
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    final public function register(Request $request): JsonResponse
    {
        $types = implode(',', [Constant::ROLE_ADMIN, Constant::ROLE_CLIENT, Constant::ROLE_EMPLOYEE]);
        $request->validate(['user_type' => 'required|in:' . $types]);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        if ($user && $request['user_type'] === Constant::ROLE_ADMIN) {
            if ($user->can(config('permission.route.create-admin-user'))) {
                (new CreateAdminUser())->create($request->all());
                return response()->json([], 201);
            }
        }

        if ($user && $request['user_type'] === Constant::ROLE_CLIENT) {
            if ($user->can(config('permission.route.create-client-user'))) {
                (new CreateClientUser())->create($request->all());
                return response()->json([], 201);
            }
        }

        if ($user && $request['user_type'] === Constant::ROLE_EMPLOYEE) {
            if ($user->can(config('permission.route.create-employee-user'))) {
                (new CreateEmployeeUser())->create($request->all());
                return response()->json([], 201);
            }
        }

        // if client wants to sign up
        if (!$user && $request['user_type'] === Constant::ROLE_CLIENT) {
            (new CreateClientUser())->create($request->all());
            return response()->json([], 201);
        }

        throw new AuthorizationException();
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    final public function profile(): JsonResponse
    {
        // TODO implement properly the user data and the profile
        $user = \App\Models\User::with('client.taxes')->with('permissions')->find(auth()->user()->id);
        return response()->json(fractal($user, UserTransformer::class)->toArray());
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    final public function taxes(): JsonResponse
    {
        // TODO implement properly the taxes
        $taxes = \App\Models\Tax::where('client_id', session('client_id'))->where('active', true)->get();
        return response()->json(['taxes' => $taxes]);
    }
}
