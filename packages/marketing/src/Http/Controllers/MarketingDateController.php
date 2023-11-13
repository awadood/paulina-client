<?php

declare(strict_types=1);

namespace Paulina\Marketing\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MarketingDate;
use Illuminate\Http\JsonResponse;
use Paulina\Marketing\Repository\Contracts\IMarketingDateRepository;

/**
 * Class \App\Models\MarketingDateController
 * @package App\Http\Controllers
 * @author Abdul Wadood
 */
class MarketingDateController extends Controller
{
    private IMarketingDateRepository $repository;

    public function __construct(IMarketingDateRepository $repository)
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

        $marketingDate = $this->repository->create($data);

        return response()->json($marketingDate, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\MarketingDate $marketingDate
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(MarketingDate $marketingDate): JsonResponse
    {
        return response()->json($marketingDate);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(int $id): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($id, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->repository->destroy($id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'description' => ['required', 'string', 'max:255'],
            'notify_before_days' => ['required', 'integer', 'max:30'],
            'date_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
