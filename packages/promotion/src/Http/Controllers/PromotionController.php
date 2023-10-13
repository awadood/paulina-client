<?php

declare(strict_types=1);

namespace Paulina\Promotion\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Paulina\Promotion\Http\Requests\PatchUpdateRequest;
use Paulina\Promotion\Repository\Contracts\IPromotionRepository;
use Paulina\Promotion\Http\Rules\PromotionCriteriaRule;
use Paulina\Promotion\Transformers\PromotionTransformer;

/**
 * Class PromotionController
 * @package Paulina\Promotion\Http\Controllers
 * @author Abdul Wadood
 */
class PromotionController extends Controller
{
    private IPromotionRepository $repository;

    public function __construct(IPromotionRepository $repository)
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
        $promotions = $this->repository->list((int) session('client_id'));
        $promotions = fractal()->collection($promotions)->transformWith(new PromotionTransformer())->toArray();
        return response()->json($promotions);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(): JsonResponse
    {
        $promotion = $this->repository->createPromotion((int) session('client_id'), $this->validatedData());

        return response()->json(fractal()->item($promotion)->transformWith(new PromotionTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Promotion $promotion
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Promotion $promotion): JsonResponse
    {
        return response()->json(fractal()->item($promotion)->transformWith(new PromotionTransformer())->toArray());
    }

    /**
     * @param \App\Models\Promotion $promotion
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Promotion $promotion): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($promotion, $data);

        return response()->json(fractal()->item($promotion)->transformWith(new PromotionTransformer())->toArray());
    }

    /**
     * Stops the promotion by updating the status to STOPPED
     *
     * @param \App\Models\Promotion $promotion
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePatch(Promotion $promotion, PatchUpdateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->repository->updatePatch($promotion, $data['patch'], $data);

        return response()->json(fractal()->item($promotion)->transformWith(new PromotionTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Promotion $promotion
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Promotion $promotion): JsonResponse
    {
        $this->repository->disableIfNotDestroy($promotion->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = [
            'description' => ['required', 'string'],
            'from_date' => ['required', 'date', 'date_format:Y-m-d H:i:s'],
            'to_date' => ['required', 'date', 'date_format:Y-m-d H:i:s', 'after:from_date'],
            'uses_per_customer' => ['integer'],
            'sort_order' => ['integer'],
            'rules_serialized' => [new PromotionCriteriaRule()],
        ];
        return request()->validate($rules);
    }
}
