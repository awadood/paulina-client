<?php

declare(strict_types=1);

namespace Paulina\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\IncomeSource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Paulina\User\Repository\Contracts\IUserRepository;
use Paulina\User\Transformers\UserTransformer;
use Spatie\Permission\Models\Role;

/**
 * Class UserController
 * @package Paulina\User\Http\Controllers
 * @author Abdul Wadood
 */
class UserController extends Controller
{
    private IUserRepository $repository;

    public function __construct(IUserRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $users = $this->repository->list((int) session('client_id'));
        return response()->json(fractal()->collection($users)->transformWith(new UserTransformer())->toArray());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Employee $employee, Role $role): JsonResponse
    {
        $data = $this->validatedData();

        $user = $this->repository->addNewUser((int) session('client_id'), $employee, $role, $data['password']);

        return response()->json(fractal()->item($user)->transformWith(new UserTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        return response()->json(fractal()->item($user)->transformWith(new UserTransformer())->toArray());
    }

    /**
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(User $user): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($user, $data);

        return response()->json(fractal()->item($user)->transformWith(new UserTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(User $user): JsonResponse
    {
        $this->repository->disableIfNotDestroy($user);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update if it is an update request.
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = ['password' => ['required', 'string', 'max:255']];
        if ($update) {
            $rules = [
                'role_id' => ['required', 'integer'],
                'user_status_code' => ['required', 'string'],
                'password' => ['nullable', 'string', 'max:255'],
            ];
        }
        return request()->validate($rules);
    }
}
