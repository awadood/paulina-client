<?php
declare(strict_types=1);

namespace Paulina\Service\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ServiceGroup;
use Illuminate\Http\JsonResponse;
use Paulina\Service\Repository\Contracts\IServiceGroupRepository;

/**
 * Class ServiceGroupController
 * @package Paulina\Service\Http\Controllers
 * @author Abdul Wadood
 */
class ServiceGroupController extends Controller
{
    private IServiceGroupRepository $repository;

    public function __construct(IServiceGroupRepository $repository)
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
        return response()->json($this->repository->list((int) session('client_id')));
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

        $serviceGroup = $this->repository->create($data);

        return response()->json($serviceGroup, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ServiceGroup $serviceGroup
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ServiceGroup $serviceGroup): JsonResponse
    {
        return response()->json($serviceGroup);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(int $id): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($id, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->repository->destroy($id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update if it is an update request.
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = ['name' => ['required', 'string', 'max:255']];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
