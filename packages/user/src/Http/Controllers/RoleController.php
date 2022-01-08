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
        $data['client_id'] = session('client_id');

        $role = $this->repository->create($data);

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
     * Remove the specified resource from storage.
     *
     * @param \Spatie\Permission\Models\Role $role
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(Role $role): JsonResponse
    {
        $this->repository->disableIfNotDestroy($role);

        return response()->json([], 204);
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
            'retail_price' => ['required', 'numeric'],
            'cost_price' => ['required', 'numeric'],
            'commission' => ['required', 'numeric'],
            'notes' => ['nullable', 'string', 'max:255'],
            'income_source_code' => ['required', 'in:'.IncomeSource::SALON.','.IncomeSource::SPA],
            'group_id' => ['required', 'integer'],
        ];
        if ($update) {
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
