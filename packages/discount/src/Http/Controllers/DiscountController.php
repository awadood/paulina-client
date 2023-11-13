<?php

declare(strict_types=1);

namespace Paulina\Discount\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\Discount;
use App\Models\DiscountType;
use Illuminate\Http\JsonResponse;
use Paulina\Discount\Repository\Contracts\IDiscountRepository;
use Paulina\Discount\Transformers\DiscountTransformer;

/**
 * Class DiscountController
 * @package Paulina\Discount\Http\Controllers
 * @author Abdul Wadood
 */
class DiscountController extends Controller
{
    private IDiscountRepository $repository;

    public function __construct(IDiscountRepository $repository)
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
        $discounts = $this->repository->list((int) session('client_id'));
        return response()->json(fractal()->collection($discounts)->transformWith(new DiscountTransformer())->toArray());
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

        $discount = $this->repository->create($data);

        return response()->json(fractal()->item($discount)->transformWith(new DiscountTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Discount $discount
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Discount $discount): JsonResponse
    {
        return response()->json(fractal()->item($discount)->transformWith(new DiscountTransformer())->toArray());
    }

    /**
     * @param \App\Models\Discount $discount
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Discount $discount): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($discount, $data);

        return response()->json(fractal()->item($discount)->transformWith(new DiscountTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Discount $discount
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(Discount $discount): JsonResponse
    {
        $this->repository->disableIfNotDestroy($discount);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $discountTypes = implode(',', [DiscountType::FIXED, DiscountType::NEW_PRICE, DiscountType::PERCENTAGE]);
        $rules = [
            'name' => ['required', new LetterSpaceNumRule()],
            'amount' => ['required', 'numeric'],
            'discount_type_code' => ['required', 'in:' . $discountTypes],
            'customer_group_id' => ['nullable', 'integer', 'exists:App\Models\CustomerGroup,id'],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
