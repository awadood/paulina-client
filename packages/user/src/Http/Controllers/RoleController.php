<?php

declare(strict_types=1);

namespace Paulina\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\IncomeSource;
use Illuminate\Http\JsonResponse;
use Paulina\User\Repository\Contracts\IRoleRepository;
use Paulina\User\Transformers\RoleTransformer;
use Spatie\Permission\Models\Role;

/**
 * Class RoleController
 * @package Paulina\Role\Http\Controllers
 * @author Abdul Wadood
 */
class RoleController extends Controller
{
    private IRoleRepository $repository;

    public function __construct(IRoleRepository $repository)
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
        $roles = $this->repository->list((int) session('client_id'), auth()->id());
        return response()->json(fractal()->collection($roles)->transformWith(new RoleTransformer())->toArray());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(): JsonResponse
    {
        $data = $this->validatedData();

        $role = $this->repository->registerNewRole(session('client_id'), $data);

        return response()->json(fractal()->item($role)->transformWith(new RoleTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \Spatie\Permission\Models\Role $role
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Role $role): JsonResponse
    {
        return response()->json(fractal()->item($role)->transformWith(new RoleTransformer())->toArray());
    }

    /**
     * @param \Spatie\Permission\Models\Role $role
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Role $role): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($role, $data);

        return response()->json(fractal()->item($role)->transformWith(new RoleTransformer())->toArray());
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update if it is an update request.
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'permissions' => ['array'],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
        }
        return request()->validate($rules);
    }
}
