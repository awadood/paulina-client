<?php

declare(strict_types=1);

namespace Paulina\Product\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\PhoneNumberRule;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Paulina\Product\Repository\Contracts\IProductRepository;
use Paulina\Product\Transformers\ProductTransformer;

/**
 * Class ProductController
 * @package Paulina\Product\Http\Controllers
 * @author Abdul Wadood
 */
class ProductController extends Controller
{
    private IProductRepository $repository;

    public function __construct(IProductRepository $repository)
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
        $products = $this->repository->list((int)session('client_id'));
        return response()->json(fractal()->collection($products)->transformWith(new ProductTransformer())->toArray());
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

        $product = $this->repository->create($data);

        return response()->json(fractal()->item($product)->transformWith(new ProductTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Product $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json(fractal()->item($product)->transformWith(new ProductTransformer())->toArray());
    }

    /**
     * @param \App\Models\Product $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Product $product): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($product, $data);

        return response()->json(fractal()->item($product)->transformWith(new ProductTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Product $product
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->repository->disableIfNotDestroy($product);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'barcode' => ['nullable', 'string', 'max:255'],
            'size' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'usage' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'company_contact' => ['nullable', new PhoneNumberRule()],
            'group_id' => ['required', 'integer']
        ];
        return request()->validate($rules);
    }
}
