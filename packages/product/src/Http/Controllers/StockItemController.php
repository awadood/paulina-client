<?php
declare(strict_types=1);

namespace Paulina\Product\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductStockItem;
use Illuminate\Http\JsonResponse;
use Paulina\Product\Repository\Contracts\IStockItemRepository;
use Paulina\Product\Transformers\ProductTransformer;

/**
 * Class StockItemController
 * @package Paulina\Product\Http\Controllers
 * @author Abdul Wadood
 */
class StockItemController extends Controller
{
    private IStockItemRepository $repository;

    public function __construct(IStockItemRepository $repository)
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
        $data['product_stock_id'] = auth()->user()->client->productStocks->first()->id;

        $this->repository->create($data);

        $product = Product::with(['stockItemStatus', 'group'])->find($data['product_id']);
        return response()->json(fractal()->item($product)->transformWith(new ProductTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ProductStockItem $stockItem
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ProductStockItem $stockItem): JsonResponse
    {
        return response()->json($stockItem);
    }

    /**
     * @param \App\Models\ProductStockItem $stockItem
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ProductStockItem $stockItem): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($stockItem, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\ProductStockItem $stockItem
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(ProductStockItem $stockItem): JsonResponse
    {
        $this->repository->destroy($stockItem->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer'],
            'notify_stock_quantity' => ['required', 'integer'],
            'cost_price' => ['required', 'numeric', 'max:255'],
            'retail_price' => ['required', 'numeric', 'max:255'],
            'sales_commission' => ['required', 'numeric', 'max:255'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
        return request()->validate($rules);
    }
}
