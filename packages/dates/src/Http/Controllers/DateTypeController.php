<?php

declare(strict_types=1);

namespace Paulina\Dates\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DateType;
use App\Http\Rules\LetterSpaceNumRule;
use Illuminate\Http\JsonResponse;
use Paulina\Dates\Repository\Contracts\IDateTypeRepository;
use Paulina\Dates\Transformers\DateTypeTransformer;

/**
 * Class DateTypeController
 * @package Paulina\Dates\Http\Controllers
 * @author Abdul Wadood
 */
class DateTypeController extends Controller
{
    private IDateTypeRepository $repository;

    public function __construct(IDateTypeRepository $repository)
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
        $dates = $this->repository->list((int) session('client_id'));
        return response()->json(
            fractal()->collection($dates)->transformWith(new DateTypeTransformer())->toArray()
        );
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

        $dateType = $this->repository->create($data);

        return response()->json(
            fractal()->item($dateType)->transformWith(new DateTypeTransformer())->toArray(),
            201
        );
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\DateType $dateType
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(DateType $dateType): JsonResponse
    {
        return response()->json(
            fractal()->item($dateType)->transformWith(new DateTypeTransformer())->toArray()
        );
    }

    /**
     * @param \App\Models\DateType $dateType
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(DateType $dateType): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($dateType, $data);

        return response()->json(
            fractal()->item($dateType)->transformWith(new DateTypeTransformer())->toArray()
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\DateType $dateType
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(DateType $dateType): JsonResponse
    {
        $this->repository->disableIfNotDestroy($dateType);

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
            'title' => ['required', new LetterSpaceNumRule()],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
