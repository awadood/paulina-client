<?php

declare(strict_types=1);

namespace Paulina\Product\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ProductGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Paulina\Product\Repository\Contracts\IProductGroupRepository;
use Paulina\Product\Transformers\ProductGroupTransformer;

/**
 * Class ProductGroupController
 * @package Paulina\Product\Http\Controllers
 * @author Abdul Wadood
 */
class ProductGroupController extends Controller
{
    private IProductGroupRepository $repository;

    public function __construct(IProductGroupRepository $repository)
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
        $productGroups = $this->repository->list((int)session('client_id'));
        return response()->json(
            fractal()->collection($productGroups)->transformWith(new ProductGroupTransformer())->toArray()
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

        $productGroup = $this->repository->create($data);

        return response()->json(
            fractal()->item($productGroup)->transformWith(new ProductGroupTransformer())->toArray(),
            201
        );
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ProductGroup $productGroup
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ProductGroup $productGroup): JsonResponse
    {
        return response()->json(
            fractal()->item($productGroup)->transformWith(new ProductGroupTransformer())->toArray()
        );
    }

    /**
     * @param \App\Models\ProductGroup $productGroup
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ProductGroup $productGroup): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($productGroup, $data);

        return response()->json(
            fractal()->item($productGroup)->transformWith(new ProductGroupTransformer())->toArray()
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\ProductGroup $productGroup
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(ProductGroup $productGroup): JsonResponse
    {
        $this->repository->disableIfNotDestroy($productGroup);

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
        $uniqueRule = Rule::unique(ProductGroup::class)->where(function ($query) {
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
