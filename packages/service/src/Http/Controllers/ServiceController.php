<?php

declare(strict_types=1);

namespace Paulina\Service\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\ServiceDurationRule;
use App\Models\IncomeSource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Paulina\Service\Repository\Contracts\IServiceRepository;
use Paulina\Service\Transformers\ServiceTransformer;

/**
 * Class ServiceController
 * @package Paulina\Service\Http\Controllers
 * @author Abdul Wadood
 */
class ServiceController extends Controller
{
    private IServiceRepository $repository;

    public function __construct(IServiceRepository $repository)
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
        $services = $this->repository->list((int) session('client_id'));
        return response()->json(fractal()->collection($services)->transformWith(new ServiceTransformer())->toArray());
    }

    /**
     * search customer.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(): JsonResponse
    {
        $data = request()->validate([
            'name' => ['nullable', 'string', 'min:3'],
        ]);

        if (count($data) === 0) {
            return response()->json([]);
        }

        $criteria[] = ['col' => 'name', 'op' => 'ilike', 'value' => '%' . $data['name'] . '%'];

        $services = $this->repository->search((int)session('client_id'), $criteria);
        return response()->json(fractal()->collection($services)->transformWith(new ServiceTransformer())->toArray());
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

        $service = $this->repository->create($data);

        return response()->json(fractal()->item($service)->transformWith(new ServiceTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Service $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Service $service): JsonResponse
    {
        return response()->json(fractal()->item($service)->transformWith(new ServiceTransformer())->toArray());
    }

    /**
     * @param \App\Models\Service $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Service $service): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($service, $data);

        return response()->json(fractal()->item($service)->transformWith(new ServiceTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Service $service
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(Service $service): JsonResponse
    {
        $this->repository->disableIfNotDestroy($service);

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
            'duration' => ['required', new ServiceDurationRule()],
            'retail_price' => ['required', 'numeric', 'gt:0'],
            'cost_price' => ['required', 'numeric', 'gt:0'],
            'commission' => ['required', 'numeric'],
            'notes' => ['nullable', 'string', 'max:255'],
            'income_source_code' => ['required', 'in:' . IncomeSource::SALON . ',' . IncomeSource::SPA],
            'group_id' => ['required', 'integer'],
            'tax_class_id' => ['required', 'integer'],
        ];
        if ($update) {
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
