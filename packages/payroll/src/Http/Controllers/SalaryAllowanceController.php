<?php

declare(strict_types=1);

namespace Paulina\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\SalaryAllowance;
use Illuminate\Http\JsonResponse;
use Paulina\Payroll\Repository\Contracts\ISalaryAllowanceRepository;

/**
 * Class SalaryAllowanceController
 * @package Paulina\Payroll\Http\Controllers
 * @author Abdul Wadood
 */
class SalaryAllowanceController extends Controller
{
    private ISalaryAllowanceRepository $repository;

    public function __construct(ISalaryAllowanceRepository $repository)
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

        $salaryAllowance = $this->repository->create($data);

        return response()->json($salaryAllowance, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\SalaryAllowance $salaryAllowance
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(SalaryAllowance $salaryAllowance): JsonResponse
    {
        return response()->json($salaryAllowance);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(int $id): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($id, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->repository->destroy($id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'title' => ['required', new LetterSpaceNumRule()],
        ];
        return request()->validate($rules);
    }
}
