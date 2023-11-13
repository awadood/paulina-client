<?php

declare(strict_types=1);

namespace Paulina\Promotion\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PromotionCoupon;
use Illuminate\Http\JsonResponse;
use Paulina\Promotion\Repository\Contracts\ICouponRepository;

/**
 * Class CouponController
 * @package Paulina\Promotion\Http\Controllers
 * @author Abdul Wadood
 */
class CouponController extends Controller
{
    private ICouponRepository $repository;

    public function __construct(ICouponRepository $repository)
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

        $coupon = $this->repository->create($data);

        return response()->json($coupon, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\PromotionCoupon $coupon
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(PromotionCoupon $coupon): JsonResponse
    {
        return response()->json($coupon);
    }

    /**
     * @param \App\Models\PromotionCoupon $coupon
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(PromotionCoupon $coupon): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($coupon, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\PromotionCoupon $coupon
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(PromotionCoupon $coupon): JsonResponse
    {
        $this->repository->destroy($coupon->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'code' => ['string', 'max:255'],
            'usage_limit' => ['integer'],
            'expiry' => ['date', 'date_format:Y-m-d'],
            'promotion_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
