<?php

declare(strict_types=1);

namespace Paulina\Service\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ServiceGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Paulina\Service\Repository\Contracts\IServiceGroupRepository;
use Paulina\Service\Transformers\ServiceGroupTransformer;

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
        $serviceGroups = $this->repository->list((int)session('client_id'));
        return response()->json(
            fractal()->collection($serviceGroups)->transformWith(new ServiceGroupTransformer())->toArray()
        );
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

        return response()->json(
            fractal()->item($serviceGroup)->transformWith(new ServiceGroupTransformer())->toArray(),
            201
        );
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ServiceGroup $serviceGroup
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ServiceGroup $serviceGroup): JsonResponse
    {
        return response()->json(
            fractal()->item($serviceGroup)->transformWith(new ServiceGroupTransformer())->toArray()
        );
    }

    /**
     * @param \App\Models\ServiceGroup $serviceGroup
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ServiceGroup $serviceGroup): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($serviceGroup, $data);

        return response()->json(
            fractal()->item($serviceGroup)->transformWith(new ServiceGroupTransformer())->toArray()
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\ServiceGroup $serviceGroup
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(ServiceGroup $serviceGroup): JsonResponse
    {
        $this->repository->disableIfNotDestroy($serviceGroup);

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
        $uniqueRule = Rule::unique(ServiceGroup::class)->where(function ($query) {
            return $query->where('client_id', session('client_id'));
        });
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
            $uniqueRule = $uniqueRule->ignore(request('id'));
        }
        $rules['name'][] = $uniqueRule;
        return request()->validate($rules);
    }
}
