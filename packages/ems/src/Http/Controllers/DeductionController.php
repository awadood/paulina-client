<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeDeduction;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IDeductionRepository;

/**
 * Class DeductionController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class DeductionController extends Controller
{
    private IDeductionRepository $repository;

    public function __construct(IDeductionRepository $repository)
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
        return response()->json($this->repository->list((int)session('client_id')));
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

        $deduction = $this->repository->create($data);

        return response()->json($deduction, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeDeduction $deduction
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(EmployeeDeduction $deduction): JsonResponse
    {
        parent::isIllegalAttempt([$deduction->employee]);

        return response()->json($deduction);
    }

    /**
     * @param \App\Models\EmployeeDeduction $deduction
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(EmployeeDeduction $deduction): JsonResponse
    {
        parent::isIllegalAttempt([$deduction->employee]);

        $data = $this->validatedData();
        $this->repository->update($deduction, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeDeduction $deduction
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(EmployeeDeduction $deduction): JsonResponse
    {
        parent::isIllegalAttempt([$deduction->employee]);

        $this->repository->destroy($deduction->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'amount' => ['required', 'numeric'],
            'year_month' => ['required', 'integer'],
            'deduction_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
