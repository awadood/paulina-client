<?php
declare(strict_types=1);

namespace Paulina\Product\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\PhoneNumberRule;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Paulina\Product\Repository\Contracts\IProductRepository;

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

        $product = $this->repository->create($data);

        return response()->json($product, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Product $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json($product);
    }

    /**
     * @param \App\Models\Product $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Product $product): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($product, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Product $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->repository->destroy($product->id);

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
            'barcode' => ['required', 'string', 'max:255'],
            'size' => ['string', 'max:255'],
            'color' => ['string', 'max:255'],
            'usage' => ['string', 'max:255'],
            'company' => ['string', 'max:255'],
            'company_contact' => [new PhoneNumberRule()],
        ];
        return request()->validate($rules);
    }
}
