<?php

declare(strict_types=1);

namespace Paulina\Product\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ProductStock;
use Illuminate\Http\JsonResponse;
use Paulina\Product\Repository\Contracts\IStockRepository;

/**
 * Class StockController
 * @package Paulina\Product\Http\Controllers
 * @author Abdul Wadood
 */
class StockController extends Controller
{
    private IStockRepository $repository;

    public function __construct(IStockRepository $repository)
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

        $stock = $this->repository->create($data);

        return response()->json($stock, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ProductStock $stock
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ProductStock $stock): JsonResponse
    {
        return response()->json($stock);
    }

    /**
     * @param \App\Models\ProductStock $stock
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ProductStock $stock): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($stock, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\ProductStock $stock
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(ProductStock $stock): JsonResponse
    {
        $this->repository->destroy($stock->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
        ];
        return request()->validate($rules);
    }
}
