<?php

declare(strict_types=1);

namespace Paulina\Tax\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\DiscountType;
use App\Models\TaxRate;
use Illuminate\Http\JsonResponse;
use Paulina\Tax\Repository\Contracts\ITaxRepository;
use Paulina\Tax\Transformers\TaxTransformer;

/**
 * Class TaxController
 * @package Paulina\Tax\Http\Controllers
 * @author Abdul Wadood
 */
class TaxController extends Controller
{
    private ITaxRepository $repository;

    public function __construct(ITaxRepository $repository)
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
        $taxes = $this->repository->list((int) session('client_id'));
        return response()->json(fractal()->collection($taxes)->transformWith(new TaxTransformer())->toArray());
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

        $tax = $this->repository->create($data);

        return response()->json(fractal()->item($tax)->transformWith(new TaxTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\TaxRate $tax
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(TaxRate $tax): JsonResponse
    {
        return response()->json(fractal()->item($tax)->transformWith(new TaxTransformer())->toArray());
    }

    /**
     * @param \App\Models\TaxRate $tax
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(TaxRate $tax): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($tax, $data);

        return response()->json(fractal()->item($tax)->transformWith(new TaxTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\TaxRate $tax
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(TaxRate $tax): JsonResponse
    {
        $this->repository->disableIfNotDestroy($tax);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $taxTypes = implode(',', [DiscountType::FIXED, DiscountType::PERCENTAGE]);
        $rules = [
            'name' => ['required', new LetterSpaceNumRule()],
            'amount' => ['required', 'numeric'],
            'tax_type_code' => ['required', 'in:' . $taxTypes],
            'customer_group_id' => ['nullable', 'integer', 'exists:App\Models\CustomerGroup,id'],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
