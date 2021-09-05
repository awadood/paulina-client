<?php
declare(strict_types=1);

namespace Paulina\Service\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\ServiceDurationRule;
use App\Models\IncomeSource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Paulina\Service\Repository\Contracts\IServiceRepository;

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

        $service = $this->repository->create($data);

        return response()->json($service, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Service $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Service $service): JsonResponse
    {
        return response()->json($service);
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
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'duration' => ['required', new ServiceDurationRule()],
            'original_price' => ['required', 'numeric'],
            'cost_price' => ['numeric'],
            'cost_notes' => ['string', 'max:255'],
            'commission' => ['required', 'numeric'],
            'additional_info' => ['string', 'max:255'],
            'income_source_code' => ['required', 'in:'.IncomeSource::SALON.','.IncomeSource::SPA],
            'group_id' => ['required', 'integer'],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
