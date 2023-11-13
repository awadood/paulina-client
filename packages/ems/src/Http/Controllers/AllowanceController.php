<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAllowance;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IAllowanceRepository;

/**
 * Class AllowanceController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class AllowanceController extends Controller
{
    private IAllowanceRepository $repository;

    public function __construct(IAllowanceRepository $repository)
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

        $allowance = $this->repository->create($data);

        return response()->json($allowance, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeAllowance $allowance
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(EmployeeAllowance $allowance): JsonResponse
    {
        parent::isIllegalAttempt([$allowance->employee]);

        return response()->json($allowance);
    }

    /**
     * @param \App\Models\EmployeeAllowance $allowance
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(EmployeeAllowance $allowance): JsonResponse
    {
        parent::isIllegalAttempt([$allowance->employee]);

        $data = $this->validatedData();
        $this->repository->update($allowance, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeAllowance $allowance
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(EmployeeAllowance $allowance): JsonResponse
    {
        parent::isIllegalAttempt([$allowance->employee]);

        $this->repository->destroy($allowance->id);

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
            'allowance_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
